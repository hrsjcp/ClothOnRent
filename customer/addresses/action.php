<?php

declare(strict_types=1);


/* ==================================================
   CUSTOMER AUTHENTICATION
================================================== */

require_once __DIR__ . '/../includes/auth.php';


/* ==================================================
   ALLOW ONLY POST REQUESTS AND VERIFY CSRF
================================================== */

customerRequirePost();


/* ==================================================
   READ REQUEST PARAMETERS
================================================== */

$action = customerPost('action');

$addressId = filter_var(
    $_POST['address_id'] ?? null,
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 1
        ]
    ]
);


/* ==================================================
   VALIDATE ACTION
================================================== */

$allowedActions = [

    'set_default',

    'delete'

];

if (!in_array($action, $allowedActions, true)) {

    customerSetFlash(
        'Invalid address action.',
        'danger'
    );

    customerRedirect('addresses/list.php');
}


/* ==================================================
   VALIDATE ADDRESS ID
================================================== */

if ($addressId === false || $addressId === null) {

    customerSetFlash(
        'Invalid address selected.',
        'danger'
    );

    customerRedirect('addresses/list.php');
}


/* ==================================================
   DATABASE CONNECTION
================================================== */

$pdo = customerDb();


/* ==================================================
   PROCESS ADDRESS ACTION
================================================== */

try {

    $pdo->beginTransaction();


    /* ==============================================
       LOCK CUSTOMER RECORD
    ============================================== */

    $lockedCustomer = customerQuery(
        "SELECT id
         FROM users
         WHERE id = ?
           AND status = 'active'
         FOR UPDATE",
        [$customerId]
    )->fetch(PDO::FETCH_ASSOC);

    if (!$lockedCustomer) {

        throw new RuntimeException(
            'Customer account is unavailable.'
        );
    }


    /* ==============================================
       VERIFY ADDRESS OWNERSHIP
    ============================================== */

    $address = customerQuery(
        "SELECT
            id,
            user_id,
            is_default
         FROM customer_addresses
         WHERE id = ?
           AND user_id = ?
         FOR UPDATE",
        [
            $addressId,
            $customerId
        ]
    )->fetch(PDO::FETCH_ASSOC);


    if (!$address) {

        $pdo->rollBack();

        customerSetFlash(
            'Address not found.',
            'danger'
        );

        customerRedirect('addresses/list.php');
    }


    /* ==============================================
       SET DEFAULT ADDRESS
    ============================================== */

    if ($action === 'set_default') {


        /* ==========================================
           REMOVE EXISTING DEFAULT ADDRESS
        ========================================== */

        customerQuery(
            "UPDATE customer_addresses
             SET is_default = 0
             WHERE user_id = ?",
            [$customerId]
        );


        /* ==========================================
           SET SELECTED ADDRESS AS DEFAULT
        ========================================== */

        customerQuery(
            "UPDATE customer_addresses
             SET is_default = 1
             WHERE id = ?
               AND user_id = ?",
            [
                $addressId,
                $customerId
            ]
        );


        /* ==========================================
           COMMIT TRANSACTION
        ========================================== */

        $pdo->commit();


        /* ==========================================
           SUCCESS MESSAGE
        ========================================== */

        customerSetFlash(
            'Your default address has been updated successfully.',
            'success'
        );

        customerRedirect(
            'addresses/list.php'
        );
    }


    /* ==============================================
       DELETE ADDRESS
    ============================================== */

    if ($action === 'delete') {


        /* ==========================================
           CHECK IF SELECTED ADDRESS IS DEFAULT
        ========================================== */

        $wasDefault =
            (int) $address['is_default'] === 1;


        /* ==========================================
           DELETE SELECTED ADDRESS
        ========================================== */

        customerQuery(
            "DELETE FROM customer_addresses
             WHERE id = ?
               AND user_id = ?",
            [
                $addressId,
                $customerId
            ]
        );


        /* ==========================================
           CHECK REMAINING ADDRESSES
        ========================================== */

        $remainingAddressCount = (int) customerQuery(
            "SELECT COUNT(*)
             FROM customer_addresses
             WHERE user_id = ?",
            [$customerId]
        )->fetchColumn();


        /* ==========================================
           CHECK IF A DEFAULT ADDRESS STILL EXISTS
        ========================================== */

        $defaultAddressCount = (int) customerQuery(
            "SELECT COUNT(*)
             FROM customer_addresses
             WHERE user_id = ?
               AND is_default = 1",
            [$customerId]
        )->fetchColumn();


        /* ==========================================
           ASSIGN A NEW DEFAULT ADDRESS
        ========================================== */

        $newDefaultAssigned = false;

        if (
            $remainingAddressCount > 0 &&
            (
                $wasDefault ||
                $defaultAddressCount !== 1
            )
        ) {


            /* ======================================
               FIND MOST RECENT SAVED ADDRESS
            ====================================== */

            $newDefaultAddress = customerQuery(
                "SELECT id
                 FROM customer_addresses
                 WHERE user_id = ?
                 ORDER BY id DESC
                 LIMIT 1",
                [$customerId]
            )->fetch(PDO::FETCH_ASSOC);


            if ($newDefaultAddress) {


                /* ==================================
                   CLEAR PREVIOUS DEFAULT FLAGS
                ================================== */

                customerQuery(
                    "UPDATE customer_addresses
                     SET is_default = 0
                     WHERE user_id = ?",
                    [$customerId]
                );


                /* ==================================
                   SET NEW DEFAULT ADDRESS
                ================================== */

                customerQuery(
                    "UPDATE customer_addresses
                     SET is_default = 1
                     WHERE id = ?
                       AND user_id = ?",
                    [
                        (int) $newDefaultAddress['id'],
                        $customerId
                    ]
                );

                $newDefaultAssigned = true;
            }
        }


        /* ==========================================
           COMMIT TRANSACTION
        ========================================== */

        $pdo->commit();


        /* ==========================================
           SUCCESS MESSAGE
        ========================================== */

        if ($newDefaultAssigned) {

            customerSetFlash(
                'Address deleted successfully. '
                    . 'Another saved address has been '
                    . 'selected as your default address.',
                'success'
            );
        } else {

            customerSetFlash(
                'Your address has been deleted successfully.',
                'success'
            );
        }

        customerRedirect(
            'addresses/list.php'
        );
    }


    /* ==============================================
       FALLBACK FOR UNHANDLED ACTION
    ============================================== */

    if ($pdo->inTransaction()) {

        $pdo->rollBack();
    }

    customerSetFlash(
        'Unable to process the requested action.',
        'danger'
    );
} catch (Throwable $e) {

    if ($pdo->inTransaction()) {

        $pdo->rollBack();
    }

    error_log(
        'Customer address action error: '
            . $e->getMessage()
    );

    customerSetFlash(
        'Unable to complete the requested action. '
            . 'Please try again later.',
        'danger'
    );
}


/* ==================================================
   REDIRECT BACK TO ADDRESS LIST
================================================== */

customerRedirect('addresses/list.php');
