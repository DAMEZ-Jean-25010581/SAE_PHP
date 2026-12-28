<?php

namespace Tests\Integration;

use PDO;
use PDOException;
use PHPUnit\Framework\TestCase;
use SAE_PHP\models\Exceptions\UserException;
use SAE_PHP\models\User;
use SAE_PHP\models\UserRepository;

/**
 * Tests de UserRepository avec une vraie base MariaDB (tables de database/mysql).
 *
 * ATTENTION : chaque test VIDE les tables User_ et PasswordReset_. Ils ne tournent donc
 * que sur une base de test dédiée, indiquée par DB_TEST_NAME (jamais la base de dev) :
 *   DB_TEST_HOST, DB_TEST_PORT, DB_TEST_USER, DB_TEST_PASS (par défaut : les valeurs DB_*).
 * Sans DB_TEST_NAME, ils sont ignorés (« skipped »).
 */
final class UserRepositoryTest extends TestCase
{
    private const MOT_DE_PASSE = 'Motdepasse-Test-2026!';

    private PDO $pdo;
    private UserRepository $repository;

    private static function env(string $nom): string
    {
        $valeur = getenv('DB_TEST_' . $nom);
        if ($valeur === false) {
            $valeur = getenv('DB_' . $nom);
        }
        return $valeur === false ? '' : $valeur;
    }

    protected function setUp(): void
    {
        $base = getenv('DB_TEST_NAME');
        if ($base === false || $base === '') {
            $this->markTestSkipped('Pas de base de test (variable DB_TEST_NAME non définie).');
        }

        try {
            $this->pdo = new PDO(
                sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', self::env('HOST') ?: '127.0.0.1', self::env('PORT') ?: '3306', $base),
                self::env('USER'),
                self::env('PASS'),
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException $e) {
            $this->markTestSkipped('Base de test injoignable : ' . $e->getMessage());
        }

        // Chaque test repart d'une base vide
        $this->pdo->exec('DELETE FROM PasswordReset_');
        $this->pdo->exec('DELETE FROM User_');
        $this->repository = new UserRepository($this->pdo);
    }

    /** Insère un utilisateur directement en base et renvoie son id. */
    private function ajouterUtilisateur(string $pseudo, int $points = 0, int $progression = 0): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO User_ (user_name, email, password_hash, total_points, progress) VALUES (?, ?, ?, ?, ?)'
        );
        $statement->execute([$pseudo, $pseudo . '@example.com', password_hash(self::MOT_DE_PASSE, PASSWORD_DEFAULT), $points, $progression]);

        return (int) $this->pdo->lastInsertId();
    }

    public function testRecherchesParPseudoEmailEtId(): void
    {
        $id = $this->ajouterUtilisateur('alice');

        $this->assertSame($id, $this->repository->findByUsername('alice')?->getId());
        $this->assertSame($id, $this->repository->findByEmail('alice@example.com')?->getId());
        $this->assertSame('alice', $this->repository->findById($id)?->getUsername());
        $this->assertSame($id, $this->repository->findByUsernameOrEmail('alice@example.com')?->getId());
        $this->assertNull($this->repository->findByUsername('inconnu'));
        $this->assertTrue($this->repository->usernameExists('alice'));
        $this->assertFalse($this->repository->emailExists('personne@example.com'));
    }

    public function testClassementDuMeilleurAuMoinsBon(): void
    {
        $this->ajouterUtilisateur('moyen', 50);
        $this->ajouterUtilisateur('premier', 90);
        $this->ajouterUtilisateur('dernier', 10);

        $this->assertSame(3, $this->repository->countAll());

        $page = $this->repository->findRankingPage(2, 0);
        $this->assertSame(['premier', 'moyen'], array_map(static fn (User $u): string => $u->getUsername(), $page));

        $page2 = $this->repository->findRankingPage(2, 2);
        $this->assertSame('dernier', $page2[0]->getUsername());
    }

    public function testConnexionAvecPseudoOuEmail(): void
    {
        $this->ajouterUtilisateur('alice');

        $this->assertSame('alice', $this->repository->login('alice', self::MOT_DE_PASSE)->getUsername());
        $this->assertSame('alice', $this->repository->login('alice@example.com', self::MOT_DE_PASSE)->getUsername());
    }

    public function testConnexionRefuseeAvecLeMemeMessage(): void
    {
        $this->ajouterUtilisateur('alice');

        // Même message pour un mauvais mot de passe et un compte inconnu (pas d'énumération des comptes)
        foreach ([['alice', 'mauvais'], ['inconnu', self::MOT_DE_PASSE]] as [$identifiant, $motDePasse]) {
            try {
                $this->repository->login($identifiant, $motDePasse);
                $this->fail('La connexion aurait dû être refusée');
            } catch (UserException $e) {
                $this->assertSame(UserException::invalidPasswordOrEmail()->getCode(), $e->getCode());
            }
        }
    }

    public function testInscriptionRefuseeSiChampVide(): void
    {
        $this->expectException(UserException::class);
        $this->expectExceptionCode(UserException::emptyField()->getCode());

        $this->repository->createUser('', 'a@example.com', self::MOT_DE_PASSE, self::MOT_DE_PASSE);
    }

    public function testInscriptionRefuseeSiEmailMalForme(): void
    {
        $this->expectExceptionCode(UserException::invalidEmailFormat()->getCode());

        $this->repository->createUser('bob', 'pas-un-email', self::MOT_DE_PASSE, self::MOT_DE_PASSE);
    }

    public function testReglesDuMotDePasse(): void
    {
        $id = $this->ajouterUtilisateur('alice');
        $cas = [
            'Court1!'                 => UserException::tooFewCharacters(),
            str_repeat('Aa1!', 19)    => UserException::tooManyCharacters(),
            'motdepasse-sans-maj1!'   => UserException::mustContainLetter(),
            'MotDePasseSansChiffre!'  => UserException::mustContainSymbol(),
            'MotDePasse1SansSymbole'  => UserException::mustContainSymbol(),
        ];

        foreach ($cas as $motDePasse => $attendue) {
            try {
                $this->repository->updatePassword($id, $motDePasse, $motDePasse);
                $this->fail("Mot de passe accepté à tort : $motDePasse");
            } catch (UserException $e) {
                $this->assertSame($attendue->getCode(), $e->getCode(), $motDePasse);
            }
        }

        $this->expectExceptionCode(UserException::passwordsDontMatch()->getCode());
        $this->repository->updatePassword($id, self::MOT_DE_PASSE, 'Autre-Motdepasse-2026!');
    }

    public function testChangementDeMotDePasse(): void
    {
        $id = $this->ajouterUtilisateur('alice');
        $nouveau = 'Nouveau-Motdepasse-2026!';

        $this->repository->updatePassword($id, $nouveau, $nouveau);

        $this->repository->checkPassword($id, $nouveau);
        $this->assertSame($id, $this->repository->login('alice', $nouveau)->getId());

        $this->expectExceptionCode(UserException::wrongCurrentPassword()->getCode());
        $this->repository->checkPassword($id, self::MOT_DE_PASSE);
    }

    public function testChangementDePseudoRefuseSiDejaPris(): void
    {
        $id = $this->ajouterUtilisateur('alice');
        $this->ajouterUtilisateur('bob');

        $this->repository->updateUsername($id, 'alice2');
        $this->assertSame('alice2', $this->repository->findById($id)?->getUsername());

        $this->expectExceptionCode(UserException::usernameAlreadyExists()->getCode());
        $this->repository->updateUsername($id, 'bob');
    }

    public function testUnIdInexistantEstRefuse(): void
    {
        $this->expectExceptionCode(UserException::invalidUserId()->getCode());

        $this->repository->updateUsername(999999, 'quelquun');
    }

    public function testReinitialisationDuMotDePasse(): void
    {
        $id = $this->ajouterUtilisateur('alice');
        $hash = hash('sha256', 'jeton-secret');

        $this->repository->createPasswordReset($id, $hash, time() + 3600);
        $this->assertTrue($this->repository->tokenExists($hash));
        $this->assertSame($id, $this->repository->findUserByResetToken($hash)?->getId());

        // Un nouveau jeton remplace l'ancien
        $hash2 = hash('sha256', 'autre-jeton');
        $this->repository->createPasswordReset($id, $hash2, time() + 3600);
        $this->assertFalse($this->repository->tokenExists($hash));

        $this->repository->deletePasswordReset($hash2);
        $this->assertFalse($this->repository->tokenExists($hash2));
    }

    public function testUnJetonExpireNestPlusValable(): void
    {
        $id = $this->ajouterUtilisateur('alice');
        $hash = hash('sha256', 'jeton-expire');

        $this->repository->createPasswordReset($id, $hash, time() - 60);

        $this->assertNull($this->repository->findUserByResetToken($hash));
    }

    public function testSuppressionDuCompteEtDeSesDonnees(): void
    {
        $id = $this->ajouterUtilisateur('alice');
        $this->repository->createPasswordReset($id, hash('sha256', 'jeton'), time() + 3600);

        $this->repository->deleteUser($id);

        $this->assertFalse($this->repository->idExists($id));
        $restants = (int) $this->pdo->query('SELECT COUNT(*) FROM PasswordReset_')->fetchColumn();
        $this->assertSame(0, $restants, 'les jetons du compte supprimé doivent disparaître (ON DELETE CASCADE)');
    }
}
