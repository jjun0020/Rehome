# Lab01_Group13

FIT2104 A5 Group Repo

## Team
Jinda Katherine Jungsukhum(34890645)
Kimiko Legowo(35922524)
Submission Date: 2/11/2026

Add your team members and roles here.

## link to the FIT GitLab repository
https://git.infotech.monash.edu/fit2104/fit2104-2026-s2/fit2104-a5-group-repo/Lab01_Group13

## filename and location of the database dump file
assessment_5/schema.sql

## working login credentials for at least one account of every required user type;
Staff Email: emma.wilson@example.com
Password: welcome123
CaseWorker Email 1: sarah.jenkins@example.com
Password: welcome123
CaseWorker Email 2: mark.wood@example.com
Password: SecureWord88

## the group's Work Breakdown Agreement
01 Data and relationships (Jinda)
02 CakePHP customization (Miko)
03 Authentication (Miko)
04 Public Donation Submission (Jinda)
05 Item-level donation review and inventory management (Jinda)
06 Item browsing, cart, and multi-item requests (Miko)
07 Item-centred allocation and concurrency protection (Miko)
08 Search and filtering (Miko)
09 Detail Page (Miko & Jinda)
10 Dashboard (Jinda)
11 Validation, workflow rules, and data integrity (Jinda)
12 Privacy and secure handling of information (Miko)
13 User experience, relationship controls, and accessibility (Jinda)
14 Item Image (Jinda)

## any additional information required by the implementation requirements.
REQUEST PDF DOWNLOAD

CakePdf configuration is required to be in app_local.php
'CakePdf' => [
    'engine' => [
        'className' => \CakePdf\Pdf\Engine\DompdfEngine::class,
    ],
    'orientation' => 'portrait',
    'margin' => ['top' => 15, 'bottom' => 15, 'left' => 15, 'right' => 15],
],

EXPIRE ALLOCATION COMMAND

The command checks for allocations with status 'Allocated' and pickup_deadlines that has passed.
For each allocation that meats the requirments, the status is changed to 'Expired' and expired_at
is recorded as the time the command is executed.
Each allocation is processed withing its own transaction to prevent roll back if one fails. 
The request_item associated with the allocation has its status changed to 'Expired' and the item
of that request has its status changed to 'Available'.
The item is now visible for the caseworker to browse.

app_local.php code because we have the gitignore.

<?php

use function Cake\Core\env;

/*
 * Local configuration file to provide any overrides to your app.php configuration.
 * Copy and save this file as app_local.php and make changes as required.
 * Note: It is not recommended to commit files with credentials such as app_local.php
 * into source code version control.
 */
return [
    /*
     * Debug Level:
     *
     * Production Mode:
     * false: No error messages, errors, or warnings shown.
     *
     * Development Mode:
     * true: Errors and warnings shown.
     */
    'debug' => true,

    /*
     * Security and encryption configuration
     *
     * - salt - A random string used in security hashing methods.
     *   The salt value is also used as the encryption key.
     *   You should treat it as extremely sensitive data.
     */
    'Security' => [
        'salt' => env('SECURITY_SALT', 'd247ab2431d9664a32521d1b2b67a749b72653b1ea8c5c3daa094788b00a9b8f'),
    ],

    /*
     * Connection information used by the ORM to connect
     * to your application's datastores.
     *
     * See app.php for more configuration options.
     */
    'Datasources' => [
        'default' => [
            'host' => 'localhost',
            'quoteIdentifiers' => true,
            /*
             * CakePHP will use the default DB port based on the driver selected
             * MySQL on MAMP uses port 8889, MAMP users will want to uncomment
             * the following line and set the port accordingly
             */
            //'port' => 'non_standard_port_number',

            'username' => 'root',
            'password' => '',

            'database' => 'assessment_5',
            /*
             * If not using the default 'public' schema with the PostgreSQL driver
             * set it here.
             */
            //'schema' => 'myapp',

            /*
             * You can use a DSN string to set the entire configuration
             */
            'url' => env('DATABASE_URL', null),
        ],

        /*
         * The test connection is used during the test suite.
         */
        'test' => [
            'host' => 'localhost',
            //'port' => 'non_standard_port_number',
            'username' => 'my_app',
            'password' => 'secret',
            'database' => 'test_myapp',
            //'schema' => 'myapp',
            'url' => env('DATABASE_TEST_URL', 'sqlite://127.0.0.1/tmp/tests.sqlite'),
        ],
    ],

    /*
     * Email configuration.
     *
     * Host and credential configuration in case you are using SmtpTransport
     *
     * See app.php for more configuration options.
     */
    'EmailTransport' => [
        'default' => [
            'host' => 'localhost',
            'port' => 25,
            'username' => null,
            'password' => null,
            'client' => null,
            'url' => env('EMAIL_TRANSPORT_DEFAULT_URL', null),
        ],
    ],
];


RUNNING THE COMMAND

In project root, enter command in terminal: bin/cake expire_allocation

## AI usage statement of each team member
Miko (Tool Used: EcoGPT) - I acknowledge that AI was used to help with:
    - 6 Generate PDF: explain how CakePdf works and debug errors regarding folder paths.
    - 7.2 Expiracy command: explain the steps to create the command and how to test it.
    READ.ME instructions for the command was written based on our own understanding.
    - 8 Filter: Making values featured in filter based off of query table instead of full table.
    ('Available' status Items instead of all Items)
Jinda (Tool Used: ChatGPT) - I acknowledge that AI was used to help with:
    - Creating the UI to match our A4 prototype.
    - 1 Generating data for schema.
    - 4 DonationOffer Controller: resolve errors.
    - 5 Item-level donation review and inventory management: 3rd party opinion when discussing
    confusion regarding the Item and Request Item statuses.
    - 9 Detail pages for PartnerAgency and User controller: resolve errors.