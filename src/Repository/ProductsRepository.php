<?php

namespace App\Repository;

use App\Entity\Products;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Products>
 */
class ProductsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Products::class);
    }

    public function findAllWithCategory(): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.category', 'c')
            ->addSelect('c')
            ->getQuery()
            ->getResult();
    }

    public function getInventorySummaryByCategory(?int $categoryId = null, bool $full = false): array
    {
        $qb = $this->createQueryBuilder('p')
            ->leftJoin('p.category', 'c')
            ->leftJoin('p.productVariants', 'pv')
            ->leftJoin('pv.stocks', 's')
            ->select('c.name as categoryName, c.id as categoryId')
            ->addSelect('p.id as productId, p.name as productName')
            ->addSelect('pv.id as variantId, pv.teaForms, pv.unit, pv.quantityPerUnit')
            ->addSelect('SUM(s.quantity) as stockQuantity')
            ->groupBy('c.id, p.id, pv.id');

        if ($categoryId) {
            $qb->where('c.id = :categoryId')
               ->setParameter('categoryId', $categoryId);
        }

        $results = $qb->getQuery()->getResult();

        $summary = [];
        foreach ($results as $result) {
            $categoryName = $result['categoryName'];
            $categoryId = $result['categoryId'];

            if (!isset($summary[$categoryName])) {
                $summary[$categoryName] = [
                    'categoryName' => $categoryName,
                    'categoryId' => $categoryId,
                    'products' => []
                ];
            }

            $variantKey = $this->getVariantKey($result['teaForms'], $result['unit'], $result['quantityPerUnit']);

            $summary[$categoryName]['products'][] = [
                'productId' => $result['productId'],
                'productName' => $result['productName'],
                'variant' => $variantKey,
                'stockQuantity' => (int)($result['stockQuantity'] ?? 0)
            ];
        }

        // Limit to 5 products per category for preview unless full is true
        if (!$full) {
            foreach ($summary as &$categoryData) {
                $categoryData['products'] = array_slice($categoryData['products'], 0, 5);
            }
        }

        return array_values($summary);
    }

    public function getCategoryDistribution(): array
    {
        $qb = $this->createQueryBuilder('p')
            ->select('c.name as categoryName, COUNT(p.id) as productCount')
            ->leftJoin('p.category', 'c')
            ->groupBy('c.id, c.name')
            ->orderBy('productCount', 'DESC');

        return $qb->getQuery()->getResult();
    }

    private function getVariantKey(?string $teaForms, ?string $unit, ?int $quantityPerUnit): string
    {
        if (!$teaForms) {
            return 'Unknown';
        }

        if (strtolower($teaForms) === 'teabag') {
            return 'Teabag';
        } elseif (strtolower($teaForms) === 'loose leaf') {
            $unitStr = $unit ? $unit : '';
            $qty = $quantityPerUnit ?? 0;
            return "Loose Leaf {$qty}{$unitStr}";
        } elseif (strtolower($teaForms) === 'powder') {
            return 'Powder';
        } else {
            return ucfirst($teaForms);
        }
    }

//    /**
//     * @return Products[] Returns an array of Products objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('p.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Products
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
