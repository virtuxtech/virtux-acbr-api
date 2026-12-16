<?php

return [

    'nfe' => [

        'library' => env(
            'ACBR_NFE_LIBRARY',
            '/opt/acbr/lib/libacbrnfe64.so'
        ),

        'header' => env(
            'ACBR_NFE_HEADER',
            '/opt/acbr/headers/ACBrNFeMT.h'
        ),

    ],

    'nfse' => [

        'library' => env(
            'ACBR_NFSE_LIBRARY',
            '/opt/acbr/lib/libacbrnfse64.so'
        ),

        'header' => env(
            'ACBR_NFSE_HEADER',
            '/opt/acbr/headers/ACBrNFSeMT.h'
        ),

    ],

    'directories' => [

        'schemas' => env(
            'ACBR_SCHEMAS_DIR',
            '/opt/acbr/schemas'
        ),

        'certificates' => env(
            'ACBR_CERTIFICATES_DIR',
            '/opt/acbr/certificados'
        ),

        'config' => env(
            'ACBR_CONFIG_DIR',
            '/opt/acbr/config'
        ),

        'logs' => env(
            'ACBR_LOG_DIR',
            '/opt/acbr/logs'
        ),

        'xml' => env(
            'ACBR_XML_DIR',
            '/opt/acbr/xml'
        ),

        'pdf' => env(
            'ACBR_PDF_DIR',
            '/opt/acbr/pdf'
        ),

    ],

];