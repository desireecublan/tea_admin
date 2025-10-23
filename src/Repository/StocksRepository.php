<?php

namespace App\Repository;

use App\Entity\Stocks;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Stocks>
 */
class StocksRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Stocks::class);
    }

    public function updateStockStatuses()
    {
        $now = new \DateTime();

        $qb = $this->createQueryBuilder('s');
        $qb->update()
            ->set('s.status', ':expired')
            ->where('s.expiryDate IS NOT NULL')
            ->andWhere('s.expiryDate < :now')
            ->setParameter('expired', 'Expired')
            ->setParameter('now', $now)
            ->getQuery()
            ->execute();

        $qb = $this->createQueryBuilder('s');
        $qb->update()
            ->set('s.status', ':outOfStock')
            ->where('s.quantity <= 0')
            ->andWhere('s.expiryDate IS NULL OR s.expiryDate >= :now')
            ->setParameter('outOfStock', 'Out of Stock')
            ->setParameter('now', $now)
            ->getQuery()
            ->execute();

        $qb = $this->createQueryBuilder('s');
        $qb->update()
            ->set('s.status', ':lowStock')
            ->where('s.quantity > 0')
            ->andWhere('s.quantity <= 10')
            ->andWhere('s.expiryDate IS NULL OR s.expiryDate >= :now')
            ->setParameter('lowStock', 'Low Stock')
            ->setParameter('now', $now)
            ->getQuery()
            ->execute();

        $qb = $this->createQueryBuilder('s');
        $qb->update()
            ->set('s.status', ':available')
            ->where('s.quantity > 10')
            ->andWhere('s.expiryDate IS NULL OR s.expiryDate >= :now')
            ->setParameter('available', 'Available')
            ->setParameter('now', $now)
            ->getQuery()
            ->execute();
    }

//    /**
//     * @return Stocks[] Returns an array of Stocks objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('s.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Stocks
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

    public function findByExpired()
    {
        return $this->createQueryBuilder('s')
            ->where('s.expiryDate IS NOT NULL')
            ->andWhere('s.expiryDate < :now')
            ->setParameter('now', new \DateTime())
            ->getQuery()
            ->getResult();
    }

    public function findLowStockProducts(int $threshold = 10): array
    {
        return $this->createQueryBuilder('s')
            ->select('p.name as productName, CONCAT(pv.teaForms, \' \', pv.unit, \' \', pv.quantityPerUnit) as variant, s.quantity')
            ->leftJoin('s.productVariant', 'pv')
            ->leftJoin('pv.product', 'p')
            ->where('s.quantity <= :threshold')
            ->andWhere('s.quantity > 0')
            ->setParameter('threshold', $threshold)
            ->orderBy('s.quantity', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findExpiredStocks(): array
    {
        return $this->createQueryBuilder('s')
            ->select('p.name as productName, CONCAT(pv.teaForms, \' \', pv.unit, \' \', pv.quantityPerUnit) as variant, s.expiryDate')
            ->leftJoin('s.productVariant', 'pv')
            ->leftJoin('pv.product', 'p')
            ->where('s.expiryDate IS NOT NULL')
            ->andWhere('s.expiryDate < :now')
            ->setParameter('now', new \DateTime())
            ->orderBy('s.expiryDate', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findDamagedStocks(): array
    {
        return $this->createQueryBuilder('s')
            ->select('p.name as productName, CONCAT(pv.teaForms, \' \', pv.unit, \' \', pv.quantityPerUnit) as variant, s.quantity')
            ->leftJoin('s.productVariant', 'pv')
            ->leftJoin('pv.product', 'p')
            ->where('s.status = :damaged')
            ->setParameter('damaged', 'Damaged')
            ->orderBy('s.quantity', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
