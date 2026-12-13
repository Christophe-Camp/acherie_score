<?php

namespace App\Repository;

use App\Entity\Score;
use App\Entity\Partie;
use App\Entity\Participant;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Score>
 */
class ScoreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Score::class);
    }

    // Récupérer les scores de tous les participants actifs d'une partie
    public function findClassementParPartie(Partie $partie): array
    {
        return $this->getEntityManager()
            ->createQueryBuilder()
            ->select(
                'p.id AS participantId',
                'p.prenom AS prenom',
                'p.categorie AS categorie',
                'p.sex AS sex',
                'p.nombreCiblesValidees AS nombreCiblesValidees',
                'COALESCE(SUM(s.point), 0) AS totalPoints'
            )
            ->from(Participant::class, 'p')
            ->leftJoin('p.scores', 's')
            ->where('p.partie = :partie')
            ->andWhere('p.statu = :statu')
            ->setParameter('partie', $partie)
            ->setParameter('statu', 'actif')
            ->groupBy(
                'p.id',
                'p.prenom',
                'p.categorie',
                'p.sex',
                'p.nombreCiblesValidees'
            )
            ->orderBy('totalPoints', 'DESC')
            ->addOrderBy('p.prenom', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }

    /**
     * Récupérer les résultats de tous les participants d'une partie,
     * y compris ceux qui ont été retirés.
     */
    public function findResultatsFinauxParPartie(Partie $partie): array
    {
        return $this->getEntityManager()
            ->createQueryBuilder()
            ->select(
                'p.id AS participantId',
                'p.prenom AS prenom',
                'p.categorie AS categorie',
                'p.sex AS sex',
                'p.statu AS statu',
                'p.nombreCiblesValidees AS nombreCiblesValidees',
                'COALESCE(SUM(s.point), 0) AS totalPoints'
            )
            ->from(Participant::class, 'p')
            ->leftJoin('p.scores', 's')
            ->where('p.partie = :partie')
            ->andWhere('p.statu IN (:statuts)')
            ->setParameter('partie', $partie)
            ->setParameter('statuts', ['actif', 'retire'])
            ->groupBy(
                'p.id',
                'p.prenom',
                'p.categorie',
                'p.sex',
                'p.statu',
                'p.nombreCiblesValidees'
            )
            ->orderBy('totalPoints', 'DESC')
            ->addOrderBy('p.prenom', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }

    /**
     * Récupérer le détail des scores d'un participant
     */
    public function findDetailsParParticipant(Participant $participant): array
    {
        return $this->getEntityManager()
            ->createQueryBuilder()
            ->select(
                'c.numero AS numeroCible',
                's.numeroFleche AS numeroFleche',
                's.point AS points',
                'v.label AS valeur',
                'v.couleur AS couleur'
            )
            ->from(Score::class, 's')
            ->join('s.cible', 'c')
            ->join('s.valeurDeNotation', 'v')
            ->where('s.participant = :participant')
            ->setParameter('participant', $participant)
            ->orderBy('c.numero', 'ASC')
            ->addOrderBy('s.numeroFleche', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }
}