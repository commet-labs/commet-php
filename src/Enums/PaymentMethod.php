<?php

declare(strict_types=1);

namespace Commet\Enums;

enum PaymentMethod: string
{
    case Card = "card";
    case Oxxo = "oxxo";
    case MercadoPago = "mercado_pago";
    case GooglePay = "google_pay";
    case Smartpix = "smartpix";
    case ApplePay = "apple_pay";
    case Link = "link";
    case Nequi = "nequi";
}
