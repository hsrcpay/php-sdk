<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The billing defaults of an account.
 *
 * @property-read CollectionSettings $collection How invoices are collected.
 * @property-read DunningSettings $dunning Retries after a failed payment.
 * @property-read TrialSettings $trial Trial behavior.
 * @property-read RenewalSettings $renewal Renewal reminders.
 * @property-read ProrationSettings $proration Proration of plan changes.
 * @property-read InvoiceSettings $invoice Invoice numbering.
 * @property-read CustomerEmailSettings $customer_emails Billing emails sent to customers.
 */
final class BillingSettings extends HsrcpayObject
{
    protected const SCHEMA = [
        'collection' => 'CollectionSettings',
        'dunning' => 'DunningSettings',
        'trial' => 'TrialSettings',
        'renewal' => 'RenewalSettings',
        'proration' => 'ProrationSettings',
        'invoice' => 'InvoiceSettings',
        'customer_emails' => 'CustomerEmailSettings',
    ];

    protected const REQUIRED = ['collection', 'dunning', 'trial', 'renewal', 'proration', 'invoice', 'customer_emails'];
}
