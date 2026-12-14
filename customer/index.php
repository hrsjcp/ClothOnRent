<?php

declare(strict_types=1);


/* ==================================================
   LOAD CUSTOMER COMMON FUNCTIONS
================================================== */

require_once __DIR__ . '/includes/common.php';


/* ==================================================
   PREVENT PAGE CACHING
================================================== */

customerNoCache();


/* ==================================================
   CHECK CUSTOMER AUTHENTICATION
================================================== */

if (customerIsLoggedIn()) {

    customerRedirect('dashboard.php');
}


/* ==================================================
   REDIRECT UNAUTHENTICATED CUSTOMER
================================================== */

customerRedirect('login.php');