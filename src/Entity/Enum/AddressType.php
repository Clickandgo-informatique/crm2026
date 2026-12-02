<?php

namespace App\Entity\Enum;

/**
 * Définit les différents usages possibles d'une adresse.
 */
enum AddressType: string
{
    case MAIN = 'main';
    case ADMINISTRATIVE = 'administrative';
    case BILLING = 'billing';
    case DELIVERY = 'delivery';
    case SHIPPING = 'shipping';
    case OTHER = 'other';

    /**
     * Retourne le libellé destiné à l'affichage.
     */
    public function getLabel(): string
    {
        return match ($this) {
            self::MAIN => 'Adresse principale',
            self::ADMINISTRATIVE => 'Adresse administrative',
            self::BILLING => 'Adresse de facturation',
            self::DELIVERY => 'Adresse de livraison',
            self::SHIPPING => 'Adresse d’expédition',
            self::OTHER => 'Autre adresse',
        };
    }
}
