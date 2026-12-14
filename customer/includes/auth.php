<?php

declare(strict_types=1);

/* ==================================================
   LOAD CUSTOMER COMMON FUNCTIONS
================================================== */

require_once __DIR__ . '/common.php';


/* ==================================================
   PREVENT CACHING OF PROTECTED PAGES
================================================== */

customerNoCache();


/* ==================================================
   VALIDATE CUSTOMER AUTHENTICATION

   This function checks:
   1. Customer session exists
   2. Session has not expired
   3. Customer exists in database
   4. Customer account is active
   5. User has CUSTOMER role

   If validation fails, the customer is
   redirected to the login page.
================================================== */

$customer = customerRequireLogin();


/* ==================================================
   AUTHENTICATED CUSTOMER INFORMATION
================================================== */

$customerId = (int) $customer['id'];

$customerName = (string) $customer['name'];

$customerEmail = (string) $customer['email'];

$customerMobile = (string) (
    $customer['mobile'] ?? ''
);

$customerStatus = (string) $customer['status'];

$customerCreatedAt = $customer['created_at'] ?? null;

$customerLastLoginAt = $customer['last_login_at'] ?? null;


/* ==================================================
   CUSTOMER AUTHENTICATION STATUS
================================================== */

$isCustomerLoggedIn = true;


/* ==================================================
   INITIALIZE CUSTOMER CSRF TOKEN
================================================== */

$customerCsrfToken = customerCsrfToken();


/* ==================================================
   CUSTOMER PROFILE INITIALS
================================================== */

$customerProfileInitials = customerInitials(
    $customerName
);
