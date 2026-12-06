<?php

namespace App\Tests\Entity;

use App\Entity\Location;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

// class LocationTest extends TestCase
// {
//     public function testPriceIsComputedWhenReturnedAtIsAfterRentedAt(): void
//     {
//         $location = new Location();
//         $rentedAt = new \DateTimeImmutable('2026-01-01 10:00:00');
//         $returnedAt = $rentedAt->modify('+4 days');

//         $location->setRentedAt($rentedAt);
//         $location->setReturnedAt($returnedAt);

//         $context = $this->createMock(ExecutionContextInterface::class);
//         $context->expects($this->never())->method('buildViolation');

//         $location->validateAndComputePrice($context);

//         $this->assertSame(4 * 0.85, $location->getPrice());
//     }

//     public function testViolationIsAddedWhenReturnedAtIsBeforeRentedAt(): void
//     {
//         $location = new Location();
//         $rentedAt = new \DateTimeImmutable('2026-01-10 10:00:00');
//         $returnedAt = $rentedAt->modify('-2 days'); // antérieur, invalide

//         $location->setRentedAt($rentedAt);
//         $location->setReturnedAt($returnedAt);

//         $violationBuilder = $this->createMock(ConstraintViolationBuilderInterface::class);
//         $violationBuilder->expects($this->once())
//             ->method('atPath')
//             ->with('returnedAt')
//             ->willReturn($violationBuilder);
//         $violationBuilder->expects($this->once())->method('addViolation');

//         $context = $this->createMock(ExecutionContextInterface::class);
//         $context->expects($this->once())
//             ->method('buildViolation')
//             ->with('Le retour ne peut pas précéder la location.')
//             ->willReturn($violationBuilder);

//         $location->validateAndComputePrice($context);

//         // Le prix ne doit pas avoir été calculé puisque les dates sont invalides.
//         $this->assertNull($location->getPrice());
//     }

//     public function testPriceIsNotRecomputedWhenLocationAlreadyHasAnId(): void
//     {
//         $location = new Location();
//         $rentedAt = new \DateTimeImmutable('2026-01-01 10:00:00');
//         $returnedAt = $rentedAt->modify('+3 days');

//         $location->setRentedAt($rentedAt);
//         $location->setReturnedAt($returnedAt);
//         $location->setPrice(999.99); // prix défini manuellement, simulateur d'édition admin

//         // On simule une entité déjà persistée (id non null) via Reflection,
//         // puisque l'id n'a pas de setter public.
//         $reflection = new \ReflectionProperty(Location::class, 'id');
//         $reflection->setAccessible(true);
//         $reflection->setValue($location, 42);

//         $context = $this->createMock(ExecutionContextInterface::class);
//         $context->expects($this->never())->method('buildViolation');

//         $location->validateAndComputePrice($context);

//         // Le prix manuel doit être préservé, pas écrasé par le calcul automatique.
//         $this->assertSame(999.99, $location->getPrice());
//     }
// }
