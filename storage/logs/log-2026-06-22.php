<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-06-22 19:36:32 --> JSON exception: {"success":false,"message":"Unknown column 'customField1' in 'field list'","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\drivers\\\\mysqli\\\\mysqli_driver.php',\n    'line' => 301,\n    'function' => 'query',\n    'class' => 'mysqli',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'ramirez\\', \\'jesus\\', \\'America\/Mexico_City\\', \\'jesus ramirez\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 27, \\'2026-06-22 19:36:32\\', \\'2026-06-22 19:36:32\\', 3)',\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_driver.php',\n    'line' => 746,\n    'function' => '_execute',\n    'class' => 'CI_DB_mysqli_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'ramirez\\', \\'jesus\\', \\'America\/Mexico_City\\', \\'jesus ramirez\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 27, \\'2026-06-22 19:36:32\\', \\'2026-06-22 19:36:32\\', 3)',\n    ),\n  ),\n  2 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_driver.php',\n    'line' => 636,\n    'function' => 'simple_query',\n    'class' => 'CI_DB_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'ramirez\\', \\'jesus\\', \\'America\/Mexico_City\\', \\'jesus ramirez\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 27, \\'2026-06-22 19:36:32\\', \\'2026-06-22 19:36:32\\', 3)',\n    ),\n  ),\n  3 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_query_builder.php',\n    'line' => 1742,\n    'function' => 'query',\n    'class' => 'CI_DB_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'ramirez\\', \\'jesus\\', \\'America\/Mexico_City\\', \\'jesus ramirez\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 27, \\'2026-06-22 19:36:32\\', \\'2026-06-22 19:36:32\\', 3)',\n    ),\n  ),\n  4 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\models\\\\Customers_model.php',\n    'line' => 271,\n    'function' => 'insert',\n    'class' => 'CI_DB_query_builder',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'users',\n      1 => \n      array (\n        'last_name' => 'ramirez',\n        'first_name' => 'jesus',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'jesus ramirez',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 27,\n        'create_datetime' => '2026-06-22 19:36:32',\n        'update_datetime' => '2026-06-22 19:36:32',\n        'id_roles' => 3,\n      ),\n    ),\n  ),\n  5 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\models\\\\Customers_model.php',\n    'line' => 73,\n    'function' => 'insert',\n    'class' => 'Customers_model',\n    'type' => '->',\n    'args' => \n    array (\n      0 => \n      array (\n        'last_name' => 'ramirez',\n        'first_name' => 'jesus',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'jesus ramirez',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 27,\n        'create_datetime' => '2026-06-22 19:36:32',\n        'update_datetime' => '2026-06-22 19:36:32',\n        'id_roles' => 3,\n      ),\n    ),\n  ),\n  6 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\controllers\\\\Booking.php',\n    'line' => 444,\n    'function' => 'save',\n    'class' => 'Customers_model',\n    'type' => '->',\n    'args' => \n    array (\n      0 => \n      array (\n        'last_name' => 'ramirez',\n        'first_name' => 'jesus',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'jesus ramirez',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 27,\n      ),\n    ),\n  ),\n  7 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  8 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Unknown column \'customField1\' in \'field list\'","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\drivers\\\\\\\\mysqli\\\\\\\\mysqli_driver.php\',\\n    \'line\' => 301,\\n    \'function\' => \'query\',\\n    \'class\' => \'mysqli\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'ramirez\\\\\', \\\\\'jesus\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'jesus ramirez\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 27, \\\\\'2026-06-22 19:36:32\\\\\', \\\\\'2026-06-22 19:36:32\\\\\', 3)\',\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_driver.php\',\\n    \'line\' => 746,\\n    \'function\' => \'_execute\',\\n    \'class\' => \'CI_DB_mysqli_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'ramirez\\\\\', \\\\\'jesus\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'jesus ramirez\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 27, \\\\\'2026-06-22 19:36:32\\\\\', \\\\\'2026-06-22 19:36:32\\\\\', 3)\',\\n    ),\\n  ),\\n  2 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_driver.php\',\\n    \'line\' => 636,\\n    \'function\' => \'simple_query\',\\n    \'class\' => \'CI_DB_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'ramirez\\\\\', \\\\\'jesus\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'jesus ramirez\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 27, \\\\\'2026-06-22 19:36:32\\\\\', \\\\\'2026-06-22 19:36:32\\\\\', 3)\',\\n    ),\\n  ),\\n  3 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_query_builder.php\',\\n    \'line\' => 1742,\\n    \'function\' => \'query\',\\n    \'class\' => \'CI_DB_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'ramirez\\\\\', \\\\\'jesus\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'jesus ramirez\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 27, \\\\\'2026-06-22 19:36:32\\\\\', \\\\\'2026-06-22 19:36:32\\\\\', 3)\',\\n    ),\\n  ),\\n  4 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\models\\\\\\\\Customers_model.php\',\\n    \'line\' => 271,\\n    \'function\' => \'insert\',\\n    \'class\' => \'CI_DB_query_builder\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'users\',\\n      1 => \\n      array (\\n        \'last_name\' => \'ramirez\',\\n        \'first_name\' => \'jesus\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'jesus ramirez\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 27,\\n        \'create_datetime\' => \'2026-06-22 19:36:32\',\\n        \'update_datetime\' => \'2026-06-22 19:36:32\',\\n        \'id_roles\' => 3,\\n      ),\\n    ),\\n  ),\\n  5 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\models\\\\\\\\Customers_model.php\',\\n    \'line\' => 73,\\n    \'function\' => \'insert\',\\n    \'class\' => \'Customers_model\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \\n      array (\\n        \'last_name\' => \'ramirez\',\\n        \'first_name\' => \'jesus\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'jesus ramirez\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 27,\\n        \'create_datetime\' => \'2026-06-22 19:36:32\',\\n        \'update_datetime\' => \'2026-06-22 19:36:32\',\\n        \'id_roles\' => 3,\\n      ),\\n    ),\\n  ),\\n  6 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\controllers\\\\\\\\Booking.php\',\\n    \'line\' => 444,\\n    \'function\' => \'save\',\\n    \'class\' => \'Customers_model\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \\n      array (\\n        \'last_name\' => \'ramirez\',\\n        \'first_name\' => \'jesus\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'jesus ramirez\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 27,\\n      ),\\n    ),\\n  ),\\n  7 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  8 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 516,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \mysqli_sql_exception::__set_state(array(
         'message' => 'Unknown column \'customField1\' in \'field list\'',
         'string' => '',
         'code' => 1054,
         'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\drivers\\mysqli\\mysqli_driver.php',
         'line' => 301,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\drivers\\mysqli\\mysqli_driver.php',
            'line' => 301,
            'function' => 'query',
            'class' => 'mysqli',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'ramirez\', \'jesus\', \'America/Mexico_City\', \'jesus ramirez\', \'\', \'\', \'\', \'\', \'english\', 27, \'2026-06-22 19:36:32\', \'2026-06-22 19:36:32\', 3)',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_driver.php',
            'line' => 746,
            'function' => '_execute',
            'class' => 'CI_DB_mysqli_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'ramirez\', \'jesus\', \'America/Mexico_City\', \'jesus ramirez\', \'\', \'\', \'\', \'\', \'english\', 27, \'2026-06-22 19:36:32\', \'2026-06-22 19:36:32\', 3)',
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_driver.php',
            'line' => 636,
            'function' => 'simple_query',
            'class' => 'CI_DB_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'ramirez\', \'jesus\', \'America/Mexico_City\', \'jesus ramirez\', \'\', \'\', \'\', \'\', \'english\', 27, \'2026-06-22 19:36:32\', \'2026-06-22 19:36:32\', 3)',
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_query_builder.php',
            'line' => 1742,
            'function' => 'query',
            'class' => 'CI_DB_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'ramirez\', \'jesus\', \'America/Mexico_City\', \'jesus ramirez\', \'\', \'\', \'\', \'\', \'english\', 27, \'2026-06-22 19:36:32\', \'2026-06-22 19:36:32\', 3)',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\models\\Customers_model.php',
            'line' => 271,
            'function' => 'insert',
            'class' => 'CI_DB_query_builder',
            'type' => '->',
            'args' => 
            array (
              0 => 'users',
              1 => 
              array (
                'last_name' => 'ramirez',
                'first_name' => 'jesus',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'jesus ramirez',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 27,
                'create_datetime' => '2026-06-22 19:36:32',
                'update_datetime' => '2026-06-22 19:36:32',
                'id_roles' => 3,
              ),
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\models\\Customers_model.php',
            'line' => 73,
            'function' => 'insert',
            'class' => 'Customers_model',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'last_name' => 'ramirez',
                'first_name' => 'jesus',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'jesus ramirez',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 27,
                'create_datetime' => '2026-06-22 19:36:32',
                'update_datetime' => '2026-06-22 19:36:32',
                'id_roles' => 3,
              ),
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
            'line' => 444,
            'function' => 'save',
            'class' => 'Customers_model',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'last_name' => 'ramirez',
                'first_name' => 'jesus',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'jesus ramirez',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 27,
              ),
            ),
          ),
          7 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          8 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
         'sqlstate' => '42S22',
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 19:36:36 --> JSON exception: {"success":false,"message":"Unknown column 'customField1' in 'field list'","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\drivers\\\\mysqli\\\\mysqli_driver.php',\n    'line' => 301,\n    'function' => 'query',\n    'class' => 'mysqli',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'ramirez\\', \\'jesus\\', \\'America\/Mexico_City\\', \\'jesus ramirez\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 27, \\'2026-06-22 19:36:36\\', \\'2026-06-22 19:36:36\\', 3)',\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_driver.php',\n    'line' => 746,\n    'function' => '_execute',\n    'class' => 'CI_DB_mysqli_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'ramirez\\', \\'jesus\\', \\'America\/Mexico_City\\', \\'jesus ramirez\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 27, \\'2026-06-22 19:36:36\\', \\'2026-06-22 19:36:36\\', 3)',\n    ),\n  ),\n  2 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_driver.php',\n    'line' => 636,\n    'function' => 'simple_query',\n    'class' => 'CI_DB_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'ramirez\\', \\'jesus\\', \\'America\/Mexico_City\\', \\'jesus ramirez\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 27, \\'2026-06-22 19:36:36\\', \\'2026-06-22 19:36:36\\', 3)',\n    ),\n  ),\n  3 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_query_builder.php',\n    'line' => 1742,\n    'function' => 'query',\n    'class' => 'CI_DB_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'ramirez\\', \\'jesus\\', \\'America\/Mexico_City\\', \\'jesus ramirez\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 27, \\'2026-06-22 19:36:36\\', \\'2026-06-22 19:36:36\\', 3)',\n    ),\n  ),\n  4 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\models\\\\Customers_model.php',\n    'line' => 271,\n    'function' => 'insert',\n    'class' => 'CI_DB_query_builder',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'users',\n      1 => \n      array (\n        'last_name' => 'ramirez',\n        'first_name' => 'jesus',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'jesus ramirez',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 27,\n        'create_datetime' => '2026-06-22 19:36:36',\n        'update_datetime' => '2026-06-22 19:36:36',\n        'id_roles' => 3,\n      ),\n    ),\n  ),\n  5 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\models\\\\Customers_model.php',\n    'line' => 73,\n    'function' => 'insert',\n    'class' => 'Customers_model',\n    'type' => '->',\n    'args' => \n    array (\n      0 => \n      array (\n        'last_name' => 'ramirez',\n        'first_name' => 'jesus',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'jesus ramirez',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 27,\n        'create_datetime' => '2026-06-22 19:36:36',\n        'update_datetime' => '2026-06-22 19:36:36',\n        'id_roles' => 3,\n      ),\n    ),\n  ),\n  6 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\controllers\\\\Booking.php',\n    'line' => 444,\n    'function' => 'save',\n    'class' => 'Customers_model',\n    'type' => '->',\n    'args' => \n    array (\n      0 => \n      array (\n        'last_name' => 'ramirez',\n        'first_name' => 'jesus',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'jesus ramirez',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 27,\n      ),\n    ),\n  ),\n  7 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  8 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Unknown column \'customField1\' in \'field list\'","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\drivers\\\\\\\\mysqli\\\\\\\\mysqli_driver.php\',\\n    \'line\' => 301,\\n    \'function\' => \'query\',\\n    \'class\' => \'mysqli\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'ramirez\\\\\', \\\\\'jesus\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'jesus ramirez\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 27, \\\\\'2026-06-22 19:36:36\\\\\', \\\\\'2026-06-22 19:36:36\\\\\', 3)\',\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_driver.php\',\\n    \'line\' => 746,\\n    \'function\' => \'_execute\',\\n    \'class\' => \'CI_DB_mysqli_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'ramirez\\\\\', \\\\\'jesus\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'jesus ramirez\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 27, \\\\\'2026-06-22 19:36:36\\\\\', \\\\\'2026-06-22 19:36:36\\\\\', 3)\',\\n    ),\\n  ),\\n  2 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_driver.php\',\\n    \'line\' => 636,\\n    \'function\' => \'simple_query\',\\n    \'class\' => \'CI_DB_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'ramirez\\\\\', \\\\\'jesus\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'jesus ramirez\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 27, \\\\\'2026-06-22 19:36:36\\\\\', \\\\\'2026-06-22 19:36:36\\\\\', 3)\',\\n    ),\\n  ),\\n  3 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_query_builder.php\',\\n    \'line\' => 1742,\\n    \'function\' => \'query\',\\n    \'class\' => \'CI_DB_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'ramirez\\\\\', \\\\\'jesus\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'jesus ramirez\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 27, \\\\\'2026-06-22 19:36:36\\\\\', \\\\\'2026-06-22 19:36:36\\\\\', 3)\',\\n    ),\\n  ),\\n  4 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\models\\\\\\\\Customers_model.php\',\\n    \'line\' => 271,\\n    \'function\' => \'insert\',\\n    \'class\' => \'CI_DB_query_builder\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'users\',\\n      1 => \\n      array (\\n        \'last_name\' => \'ramirez\',\\n        \'first_name\' => \'jesus\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'jesus ramirez\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 27,\\n        \'create_datetime\' => \'2026-06-22 19:36:36\',\\n        \'update_datetime\' => \'2026-06-22 19:36:36\',\\n        \'id_roles\' => 3,\\n      ),\\n    ),\\n  ),\\n  5 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\models\\\\\\\\Customers_model.php\',\\n    \'line\' => 73,\\n    \'function\' => \'insert\',\\n    \'class\' => \'Customers_model\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \\n      array (\\n        \'last_name\' => \'ramirez\',\\n        \'first_name\' => \'jesus\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'jesus ramirez\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 27,\\n        \'create_datetime\' => \'2026-06-22 19:36:36\',\\n        \'update_datetime\' => \'2026-06-22 19:36:36\',\\n        \'id_roles\' => 3,\\n      ),\\n    ),\\n  ),\\n  6 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\controllers\\\\\\\\Booking.php\',\\n    \'line\' => 444,\\n    \'function\' => \'save\',\\n    \'class\' => \'Customers_model\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \\n      array (\\n        \'last_name\' => \'ramirez\',\\n        \'first_name\' => \'jesus\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'jesus ramirez\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 27,\\n      ),\\n    ),\\n  ),\\n  7 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  8 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 516,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \mysqli_sql_exception::__set_state(array(
         'message' => 'Unknown column \'customField1\' in \'field list\'',
         'string' => '',
         'code' => 1054,
         'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\drivers\\mysqli\\mysqli_driver.php',
         'line' => 301,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\drivers\\mysqli\\mysqli_driver.php',
            'line' => 301,
            'function' => 'query',
            'class' => 'mysqli',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'ramirez\', \'jesus\', \'America/Mexico_City\', \'jesus ramirez\', \'\', \'\', \'\', \'\', \'english\', 27, \'2026-06-22 19:36:36\', \'2026-06-22 19:36:36\', 3)',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_driver.php',
            'line' => 746,
            'function' => '_execute',
            'class' => 'CI_DB_mysqli_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'ramirez\', \'jesus\', \'America/Mexico_City\', \'jesus ramirez\', \'\', \'\', \'\', \'\', \'english\', 27, \'2026-06-22 19:36:36\', \'2026-06-22 19:36:36\', 3)',
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_driver.php',
            'line' => 636,
            'function' => 'simple_query',
            'class' => 'CI_DB_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'ramirez\', \'jesus\', \'America/Mexico_City\', \'jesus ramirez\', \'\', \'\', \'\', \'\', \'english\', 27, \'2026-06-22 19:36:36\', \'2026-06-22 19:36:36\', 3)',
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_query_builder.php',
            'line' => 1742,
            'function' => 'query',
            'class' => 'CI_DB_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'ramirez\', \'jesus\', \'America/Mexico_City\', \'jesus ramirez\', \'\', \'\', \'\', \'\', \'english\', 27, \'2026-06-22 19:36:36\', \'2026-06-22 19:36:36\', 3)',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\models\\Customers_model.php',
            'line' => 271,
            'function' => 'insert',
            'class' => 'CI_DB_query_builder',
            'type' => '->',
            'args' => 
            array (
              0 => 'users',
              1 => 
              array (
                'last_name' => 'ramirez',
                'first_name' => 'jesus',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'jesus ramirez',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 27,
                'create_datetime' => '2026-06-22 19:36:36',
                'update_datetime' => '2026-06-22 19:36:36',
                'id_roles' => 3,
              ),
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\models\\Customers_model.php',
            'line' => 73,
            'function' => 'insert',
            'class' => 'Customers_model',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'last_name' => 'ramirez',
                'first_name' => 'jesus',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'jesus ramirez',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 27,
                'create_datetime' => '2026-06-22 19:36:36',
                'update_datetime' => '2026-06-22 19:36:36',
                'id_roles' => 3,
              ),
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
            'line' => 444,
            'function' => 'save',
            'class' => 'Customers_model',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'last_name' => 'ramirez',
                'first_name' => 'jesus',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'jesus ramirez',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 27,
              ),
            ),
          ),
          7 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          8 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
         'sqlstate' => '42S22',
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 19:36:53 --> JSON exception: {"success":false,"message":"Unknown column 'customField1' in 'field list'","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\drivers\\\\mysqli\\\\mysqli_driver.php',\n    'line' => 301,\n    'function' => 'query',\n    'class' => 'mysqli',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'ramirez\\', \\'jesus\\', \\'America\/Mexico_City\\', \\'jesus ramirez\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 27, \\'2026-06-22 19:36:53\\', \\'2026-06-22 19:36:53\\', 3)',\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_driver.php',\n    'line' => 746,\n    'function' => '_execute',\n    'class' => 'CI_DB_mysqli_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'ramirez\\', \\'jesus\\', \\'America\/Mexico_City\\', \\'jesus ramirez\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 27, \\'2026-06-22 19:36:53\\', \\'2026-06-22 19:36:53\\', 3)',\n    ),\n  ),\n  2 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_driver.php',\n    'line' => 636,\n    'function' => 'simple_query',\n    'class' => 'CI_DB_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'ramirez\\', \\'jesus\\', \\'America\/Mexico_City\\', \\'jesus ramirez\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 27, \\'2026-06-22 19:36:53\\', \\'2026-06-22 19:36:53\\', 3)',\n    ),\n  ),\n  3 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_query_builder.php',\n    'line' => 1742,\n    'function' => 'query',\n    'class' => 'CI_DB_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'ramirez\\', \\'jesus\\', \\'America\/Mexico_City\\', \\'jesus ramirez\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 27, \\'2026-06-22 19:36:53\\', \\'2026-06-22 19:36:53\\', 3)',\n    ),\n  ),\n  4 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\models\\\\Customers_model.php',\n    'line' => 271,\n    'function' => 'insert',\n    'class' => 'CI_DB_query_builder',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'users',\n      1 => \n      array (\n        'last_name' => 'ramirez',\n        'first_name' => 'jesus',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'jesus ramirez',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 27,\n        'create_datetime' => '2026-06-22 19:36:53',\n        'update_datetime' => '2026-06-22 19:36:53',\n        'id_roles' => 3,\n      ),\n    ),\n  ),\n  5 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\models\\\\Customers_model.php',\n    'line' => 73,\n    'function' => 'insert',\n    'class' => 'Customers_model',\n    'type' => '->',\n    'args' => \n    array (\n      0 => \n      array (\n        'last_name' => 'ramirez',\n        'first_name' => 'jesus',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'jesus ramirez',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 27,\n        'create_datetime' => '2026-06-22 19:36:53',\n        'update_datetime' => '2026-06-22 19:36:53',\n        'id_roles' => 3,\n      ),\n    ),\n  ),\n  6 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\controllers\\\\Booking.php',\n    'line' => 444,\n    'function' => 'save',\n    'class' => 'Customers_model',\n    'type' => '->',\n    'args' => \n    array (\n      0 => \n      array (\n        'last_name' => 'ramirez',\n        'first_name' => 'jesus',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'jesus ramirez',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 27,\n      ),\n    ),\n  ),\n  7 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  8 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Unknown column \'customField1\' in \'field list\'","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\drivers\\\\\\\\mysqli\\\\\\\\mysqli_driver.php\',\\n    \'line\' => 301,\\n    \'function\' => \'query\',\\n    \'class\' => \'mysqli\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'ramirez\\\\\', \\\\\'jesus\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'jesus ramirez\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 27, \\\\\'2026-06-22 19:36:53\\\\\', \\\\\'2026-06-22 19:36:53\\\\\', 3)\',\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_driver.php\',\\n    \'line\' => 746,\\n    \'function\' => \'_execute\',\\n    \'class\' => \'CI_DB_mysqli_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'ramirez\\\\\', \\\\\'jesus\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'jesus ramirez\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 27, \\\\\'2026-06-22 19:36:53\\\\\', \\\\\'2026-06-22 19:36:53\\\\\', 3)\',\\n    ),\\n  ),\\n  2 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_driver.php\',\\n    \'line\' => 636,\\n    \'function\' => \'simple_query\',\\n    \'class\' => \'CI_DB_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'ramirez\\\\\', \\\\\'jesus\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'jesus ramirez\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 27, \\\\\'2026-06-22 19:36:53\\\\\', \\\\\'2026-06-22 19:36:53\\\\\', 3)\',\\n    ),\\n  ),\\n  3 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_query_builder.php\',\\n    \'line\' => 1742,\\n    \'function\' => \'query\',\\n    \'class\' => \'CI_DB_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'ramirez\\\\\', \\\\\'jesus\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'jesus ramirez\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 27, \\\\\'2026-06-22 19:36:53\\\\\', \\\\\'2026-06-22 19:36:53\\\\\', 3)\',\\n    ),\\n  ),\\n  4 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\models\\\\\\\\Customers_model.php\',\\n    \'line\' => 271,\\n    \'function\' => \'insert\',\\n    \'class\' => \'CI_DB_query_builder\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'users\',\\n      1 => \\n      array (\\n        \'last_name\' => \'ramirez\',\\n        \'first_name\' => \'jesus\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'jesus ramirez\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 27,\\n        \'create_datetime\' => \'2026-06-22 19:36:53\',\\n        \'update_datetime\' => \'2026-06-22 19:36:53\',\\n        \'id_roles\' => 3,\\n      ),\\n    ),\\n  ),\\n  5 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\models\\\\\\\\Customers_model.php\',\\n    \'line\' => 73,\\n    \'function\' => \'insert\',\\n    \'class\' => \'Customers_model\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \\n      array (\\n        \'last_name\' => \'ramirez\',\\n        \'first_name\' => \'jesus\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'jesus ramirez\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 27,\\n        \'create_datetime\' => \'2026-06-22 19:36:53\',\\n        \'update_datetime\' => \'2026-06-22 19:36:53\',\\n        \'id_roles\' => 3,\\n      ),\\n    ),\\n  ),\\n  6 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\controllers\\\\\\\\Booking.php\',\\n    \'line\' => 444,\\n    \'function\' => \'save\',\\n    \'class\' => \'Customers_model\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \\n      array (\\n        \'last_name\' => \'ramirez\',\\n        \'first_name\' => \'jesus\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'jesus ramirez\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 27,\\n      ),\\n    ),\\n  ),\\n  7 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  8 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 516,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \mysqli_sql_exception::__set_state(array(
         'message' => 'Unknown column \'customField1\' in \'field list\'',
         'string' => '',
         'code' => 1054,
         'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\drivers\\mysqli\\mysqli_driver.php',
         'line' => 301,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\drivers\\mysqli\\mysqli_driver.php',
            'line' => 301,
            'function' => 'query',
            'class' => 'mysqli',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'ramirez\', \'jesus\', \'America/Mexico_City\', \'jesus ramirez\', \'\', \'\', \'\', \'\', \'english\', 27, \'2026-06-22 19:36:53\', \'2026-06-22 19:36:53\', 3)',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_driver.php',
            'line' => 746,
            'function' => '_execute',
            'class' => 'CI_DB_mysqli_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'ramirez\', \'jesus\', \'America/Mexico_City\', \'jesus ramirez\', \'\', \'\', \'\', \'\', \'english\', 27, \'2026-06-22 19:36:53\', \'2026-06-22 19:36:53\', 3)',
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_driver.php',
            'line' => 636,
            'function' => 'simple_query',
            'class' => 'CI_DB_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'ramirez\', \'jesus\', \'America/Mexico_City\', \'jesus ramirez\', \'\', \'\', \'\', \'\', \'english\', 27, \'2026-06-22 19:36:53\', \'2026-06-22 19:36:53\', 3)',
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_query_builder.php',
            'line' => 1742,
            'function' => 'query',
            'class' => 'CI_DB_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'ramirez\', \'jesus\', \'America/Mexico_City\', \'jesus ramirez\', \'\', \'\', \'\', \'\', \'english\', 27, \'2026-06-22 19:36:53\', \'2026-06-22 19:36:53\', 3)',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\models\\Customers_model.php',
            'line' => 271,
            'function' => 'insert',
            'class' => 'CI_DB_query_builder',
            'type' => '->',
            'args' => 
            array (
              0 => 'users',
              1 => 
              array (
                'last_name' => 'ramirez',
                'first_name' => 'jesus',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'jesus ramirez',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 27,
                'create_datetime' => '2026-06-22 19:36:53',
                'update_datetime' => '2026-06-22 19:36:53',
                'id_roles' => 3,
              ),
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\models\\Customers_model.php',
            'line' => 73,
            'function' => 'insert',
            'class' => 'Customers_model',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'last_name' => 'ramirez',
                'first_name' => 'jesus',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'jesus ramirez',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 27,
                'create_datetime' => '2026-06-22 19:36:53',
                'update_datetime' => '2026-06-22 19:36:53',
                'id_roles' => 3,
              ),
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
            'line' => 444,
            'function' => 'save',
            'class' => 'Customers_model',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'last_name' => 'ramirez',
                'first_name' => 'jesus',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'jesus ramirez',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 27,
              ),
            ),
          ),
          7 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          8 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
         'sqlstate' => '42S22',
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 19:37:59 --> JSON exception: {"success":false,"message":"Unknown column 'customField1' in 'field list'","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\drivers\\\\mysqli\\\\mysqli_driver.php',\n    'line' => 301,\n    'function' => 'query',\n    'class' => 'mysqli',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'mice\\', \\'robert\\', \\'America\/Mexico_City\\', \\'robert mice\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 28, \\'2026-06-22 19:37:59\\', \\'2026-06-22 19:37:59\\', 3)',\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_driver.php',\n    'line' => 746,\n    'function' => '_execute',\n    'class' => 'CI_DB_mysqli_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'mice\\', \\'robert\\', \\'America\/Mexico_City\\', \\'robert mice\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 28, \\'2026-06-22 19:37:59\\', \\'2026-06-22 19:37:59\\', 3)',\n    ),\n  ),\n  2 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_driver.php',\n    'line' => 636,\n    'function' => 'simple_query',\n    'class' => 'CI_DB_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'mice\\', \\'robert\\', \\'America\/Mexico_City\\', \\'robert mice\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 28, \\'2026-06-22 19:37:59\\', \\'2026-06-22 19:37:59\\', 3)',\n    ),\n  ),\n  3 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_query_builder.php',\n    'line' => 1742,\n    'function' => 'query',\n    'class' => 'CI_DB_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'mice\\', \\'robert\\', \\'America\/Mexico_City\\', \\'robert mice\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 28, \\'2026-06-22 19:37:59\\', \\'2026-06-22 19:37:59\\', 3)',\n    ),\n  ),\n  4 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\models\\\\Customers_model.php',\n    'line' => 271,\n    'function' => 'insert',\n    'class' => 'CI_DB_query_builder',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'users',\n      1 => \n      array (\n        'last_name' => 'mice',\n        'first_name' => 'robert',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'robert mice',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 28,\n        'create_datetime' => '2026-06-22 19:37:59',\n        'update_datetime' => '2026-06-22 19:37:59',\n        'id_roles' => 3,\n      ),\n    ),\n  ),\n  5 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\models\\\\Customers_model.php',\n    'line' => 73,\n    'function' => 'insert',\n    'class' => 'Customers_model',\n    'type' => '->',\n    'args' => \n    array (\n      0 => \n      array (\n        'last_name' => 'mice',\n        'first_name' => 'robert',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'robert mice',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 28,\n        'create_datetime' => '2026-06-22 19:37:59',\n        'update_datetime' => '2026-06-22 19:37:59',\n        'id_roles' => 3,\n      ),\n    ),\n  ),\n  6 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\controllers\\\\Booking.php',\n    'line' => 444,\n    'function' => 'save',\n    'class' => 'Customers_model',\n    'type' => '->',\n    'args' => \n    array (\n      0 => \n      array (\n        'last_name' => 'mice',\n        'first_name' => 'robert',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'robert mice',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 28,\n      ),\n    ),\n  ),\n  7 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  8 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Unknown column \'customField1\' in \'field list\'","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\drivers\\\\\\\\mysqli\\\\\\\\mysqli_driver.php\',\\n    \'line\' => 301,\\n    \'function\' => \'query\',\\n    \'class\' => \'mysqli\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'mice\\\\\', \\\\\'robert\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'robert mice\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 28, \\\\\'2026-06-22 19:37:59\\\\\', \\\\\'2026-06-22 19:37:59\\\\\', 3)\',\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_driver.php\',\\n    \'line\' => 746,\\n    \'function\' => \'_execute\',\\n    \'class\' => \'CI_DB_mysqli_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'mice\\\\\', \\\\\'robert\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'robert mice\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 28, \\\\\'2026-06-22 19:37:59\\\\\', \\\\\'2026-06-22 19:37:59\\\\\', 3)\',\\n    ),\\n  ),\\n  2 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_driver.php\',\\n    \'line\' => 636,\\n    \'function\' => \'simple_query\',\\n    \'class\' => \'CI_DB_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'mice\\\\\', \\\\\'robert\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'robert mice\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 28, \\\\\'2026-06-22 19:37:59\\\\\', \\\\\'2026-06-22 19:37:59\\\\\', 3)\',\\n    ),\\n  ),\\n  3 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_query_builder.php\',\\n    \'line\' => 1742,\\n    \'function\' => \'query\',\\n    \'class\' => \'CI_DB_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'mice\\\\\', \\\\\'robert\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'robert mice\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 28, \\\\\'2026-06-22 19:37:59\\\\\', \\\\\'2026-06-22 19:37:59\\\\\', 3)\',\\n    ),\\n  ),\\n  4 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\models\\\\\\\\Customers_model.php\',\\n    \'line\' => 271,\\n    \'function\' => \'insert\',\\n    \'class\' => \'CI_DB_query_builder\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'users\',\\n      1 => \\n      array (\\n        \'last_name\' => \'mice\',\\n        \'first_name\' => \'robert\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'robert mice\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 28,\\n        \'create_datetime\' => \'2026-06-22 19:37:59\',\\n        \'update_datetime\' => \'2026-06-22 19:37:59\',\\n        \'id_roles\' => 3,\\n      ),\\n    ),\\n  ),\\n  5 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\models\\\\\\\\Customers_model.php\',\\n    \'line\' => 73,\\n    \'function\' => \'insert\',\\n    \'class\' => \'Customers_model\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \\n      array (\\n        \'last_name\' => \'mice\',\\n        \'first_name\' => \'robert\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'robert mice\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 28,\\n        \'create_datetime\' => \'2026-06-22 19:37:59\',\\n        \'update_datetime\' => \'2026-06-22 19:37:59\',\\n        \'id_roles\' => 3,\\n      ),\\n    ),\\n  ),\\n  6 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\controllers\\\\\\\\Booking.php\',\\n    \'line\' => 444,\\n    \'function\' => \'save\',\\n    \'class\' => \'Customers_model\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \\n      array (\\n        \'last_name\' => \'mice\',\\n        \'first_name\' => \'robert\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'robert mice\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 28,\\n      ),\\n    ),\\n  ),\\n  7 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  8 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 516,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \mysqli_sql_exception::__set_state(array(
         'message' => 'Unknown column \'customField1\' in \'field list\'',
         'string' => '',
         'code' => 1054,
         'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\drivers\\mysqli\\mysqli_driver.php',
         'line' => 301,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\drivers\\mysqli\\mysqli_driver.php',
            'line' => 301,
            'function' => 'query',
            'class' => 'mysqli',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'mice\', \'robert\', \'America/Mexico_City\', \'robert mice\', \'\', \'\', \'\', \'\', \'english\', 28, \'2026-06-22 19:37:59\', \'2026-06-22 19:37:59\', 3)',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_driver.php',
            'line' => 746,
            'function' => '_execute',
            'class' => 'CI_DB_mysqli_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'mice\', \'robert\', \'America/Mexico_City\', \'robert mice\', \'\', \'\', \'\', \'\', \'english\', 28, \'2026-06-22 19:37:59\', \'2026-06-22 19:37:59\', 3)',
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_driver.php',
            'line' => 636,
            'function' => 'simple_query',
            'class' => 'CI_DB_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'mice\', \'robert\', \'America/Mexico_City\', \'robert mice\', \'\', \'\', \'\', \'\', \'english\', 28, \'2026-06-22 19:37:59\', \'2026-06-22 19:37:59\', 3)',
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_query_builder.php',
            'line' => 1742,
            'function' => 'query',
            'class' => 'CI_DB_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'mice\', \'robert\', \'America/Mexico_City\', \'robert mice\', \'\', \'\', \'\', \'\', \'english\', 28, \'2026-06-22 19:37:59\', \'2026-06-22 19:37:59\', 3)',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\models\\Customers_model.php',
            'line' => 271,
            'function' => 'insert',
            'class' => 'CI_DB_query_builder',
            'type' => '->',
            'args' => 
            array (
              0 => 'users',
              1 => 
              array (
                'last_name' => 'mice',
                'first_name' => 'robert',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'robert mice',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 28,
                'create_datetime' => '2026-06-22 19:37:59',
                'update_datetime' => '2026-06-22 19:37:59',
                'id_roles' => 3,
              ),
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\models\\Customers_model.php',
            'line' => 73,
            'function' => 'insert',
            'class' => 'Customers_model',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'last_name' => 'mice',
                'first_name' => 'robert',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'robert mice',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 28,
                'create_datetime' => '2026-06-22 19:37:59',
                'update_datetime' => '2026-06-22 19:37:59',
                'id_roles' => 3,
              ),
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
            'line' => 444,
            'function' => 'save',
            'class' => 'Customers_model',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'last_name' => 'mice',
                'first_name' => 'robert',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'robert mice',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 28,
              ),
            ),
          ),
          7 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          8 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
         'sqlstate' => '42S22',
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 19:50:11 --> JSON exception: {"success":false,"message":"Unknown column 'customField1' in 'field list'","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\drivers\\\\mysqli\\\\mysqli_driver.php',\n    'line' => 301,\n    'function' => 'query',\n    'class' => 'mysqli',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'mice\\', \\'robert\\', \\'America\/Mexico_City\\', \\'robert mice\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 28, \\'2026-06-22 19:50:11\\', \\'2026-06-22 19:50:11\\', 3)',\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_driver.php',\n    'line' => 746,\n    'function' => '_execute',\n    'class' => 'CI_DB_mysqli_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'mice\\', \\'robert\\', \\'America\/Mexico_City\\', \\'robert mice\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 28, \\'2026-06-22 19:50:11\\', \\'2026-06-22 19:50:11\\', 3)',\n    ),\n  ),\n  2 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_driver.php',\n    'line' => 636,\n    'function' => 'simple_query',\n    'class' => 'CI_DB_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'mice\\', \\'robert\\', \\'America\/Mexico_City\\', \\'robert mice\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 28, \\'2026-06-22 19:50:11\\', \\'2026-06-22 19:50:11\\', 3)',\n    ),\n  ),\n  3 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_query_builder.php',\n    'line' => 1742,\n    'function' => 'query',\n    'class' => 'CI_DB_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'mice\\', \\'robert\\', \\'America\/Mexico_City\\', \\'robert mice\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 28, \\'2026-06-22 19:50:11\\', \\'2026-06-22 19:50:11\\', 3)',\n    ),\n  ),\n  4 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\models\\\\Customers_model.php',\n    'line' => 271,\n    'function' => 'insert',\n    'class' => 'CI_DB_query_builder',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'users',\n      1 => \n      array (\n        'last_name' => 'mice',\n        'first_name' => 'robert',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'robert mice',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 28,\n        'create_datetime' => '2026-06-22 19:50:11',\n        'update_datetime' => '2026-06-22 19:50:11',\n        'id_roles' => 3,\n      ),\n    ),\n  ),\n  5 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\models\\\\Customers_model.php',\n    'line' => 73,\n    'function' => 'insert',\n    'class' => 'Customers_model',\n    'type' => '->',\n    'args' => \n    array (\n      0 => \n      array (\n        'last_name' => 'mice',\n        'first_name' => 'robert',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'robert mice',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 28,\n        'create_datetime' => '2026-06-22 19:50:11',\n        'update_datetime' => '2026-06-22 19:50:11',\n        'id_roles' => 3,\n      ),\n    ),\n  ),\n  6 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\controllers\\\\Booking.php',\n    'line' => 3,\n    'function' => 'save',\n    'class' => 'Customers_model',\n    'type' => '->',\n    'args' => \n    array (\n      0 => \n      array (\n        'last_name' => 'mice',\n        'first_name' => 'robert',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'robert mice',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 28,\n      ),\n    ),\n  ),\n  7 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  8 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Unknown column \'customField1\' in \'field list\'","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\drivers\\\\\\\\mysqli\\\\\\\\mysqli_driver.php\',\\n    \'line\' => 301,\\n    \'function\' => \'query\',\\n    \'class\' => \'mysqli\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'mice\\\\\', \\\\\'robert\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'robert mice\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 28, \\\\\'2026-06-22 19:50:11\\\\\', \\\\\'2026-06-22 19:50:11\\\\\', 3)\',\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_driver.php\',\\n    \'line\' => 746,\\n    \'function\' => \'_execute\',\\n    \'class\' => \'CI_DB_mysqli_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'mice\\\\\', \\\\\'robert\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'robert mice\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 28, \\\\\'2026-06-22 19:50:11\\\\\', \\\\\'2026-06-22 19:50:11\\\\\', 3)\',\\n    ),\\n  ),\\n  2 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_driver.php\',\\n    \'line\' => 636,\\n    \'function\' => \'simple_query\',\\n    \'class\' => \'CI_DB_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'mice\\\\\', \\\\\'robert\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'robert mice\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 28, \\\\\'2026-06-22 19:50:11\\\\\', \\\\\'2026-06-22 19:50:11\\\\\', 3)\',\\n    ),\\n  ),\\n  3 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_query_builder.php\',\\n    \'line\' => 1742,\\n    \'function\' => \'query\',\\n    \'class\' => \'CI_DB_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'mice\\\\\', \\\\\'robert\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'robert mice\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 28, \\\\\'2026-06-22 19:50:11\\\\\', \\\\\'2026-06-22 19:50:11\\\\\', 3)\',\\n    ),\\n  ),\\n  4 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\models\\\\\\\\Customers_model.php\',\\n    \'line\' => 271,\\n    \'function\' => \'insert\',\\n    \'class\' => \'CI_DB_query_builder\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'users\',\\n      1 => \\n      array (\\n        \'last_name\' => \'mice\',\\n        \'first_name\' => \'robert\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'robert mice\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 28,\\n        \'create_datetime\' => \'2026-06-22 19:50:11\',\\n        \'update_datetime\' => \'2026-06-22 19:50:11\',\\n        \'id_roles\' => 3,\\n      ),\\n    ),\\n  ),\\n  5 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\models\\\\\\\\Customers_model.php\',\\n    \'line\' => 73,\\n    \'function\' => \'insert\',\\n    \'class\' => \'Customers_model\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \\n      array (\\n        \'last_name\' => \'mice\',\\n        \'first_name\' => \'robert\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'robert mice\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 28,\\n        \'create_datetime\' => \'2026-06-22 19:50:11\',\\n        \'update_datetime\' => \'2026-06-22 19:50:11\',\\n        \'id_roles\' => 3,\\n      ),\\n    ),\\n  ),\\n  6 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\controllers\\\\\\\\Booking.php\',\\n    \'line\' => 3,\\n    \'function\' => \'save\',\\n    \'class\' => \'Customers_model\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \\n      array (\\n        \'last_name\' => \'mice\',\\n        \'first_name\' => \'robert\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'robert mice\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 28,\\n      ),\\n    ),\\n  ),\\n  7 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  8 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 3,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \mysqli_sql_exception::__set_state(array(
         'message' => 'Unknown column \'customField1\' in \'field list\'',
         'string' => '',
         'code' => 1054,
         'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\drivers\\mysqli\\mysqli_driver.php',
         'line' => 301,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\drivers\\mysqli\\mysqli_driver.php',
            'line' => 301,
            'function' => 'query',
            'class' => 'mysqli',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'mice\', \'robert\', \'America/Mexico_City\', \'robert mice\', \'\', \'\', \'\', \'\', \'english\', 28, \'2026-06-22 19:50:11\', \'2026-06-22 19:50:11\', 3)',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_driver.php',
            'line' => 746,
            'function' => '_execute',
            'class' => 'CI_DB_mysqli_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'mice\', \'robert\', \'America/Mexico_City\', \'robert mice\', \'\', \'\', \'\', \'\', \'english\', 28, \'2026-06-22 19:50:11\', \'2026-06-22 19:50:11\', 3)',
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_driver.php',
            'line' => 636,
            'function' => 'simple_query',
            'class' => 'CI_DB_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'mice\', \'robert\', \'America/Mexico_City\', \'robert mice\', \'\', \'\', \'\', \'\', \'english\', 28, \'2026-06-22 19:50:11\', \'2026-06-22 19:50:11\', 3)',
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_query_builder.php',
            'line' => 1742,
            'function' => 'query',
            'class' => 'CI_DB_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'mice\', \'robert\', \'America/Mexico_City\', \'robert mice\', \'\', \'\', \'\', \'\', \'english\', 28, \'2026-06-22 19:50:11\', \'2026-06-22 19:50:11\', 3)',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\models\\Customers_model.php',
            'line' => 271,
            'function' => 'insert',
            'class' => 'CI_DB_query_builder',
            'type' => '->',
            'args' => 
            array (
              0 => 'users',
              1 => 
              array (
                'last_name' => 'mice',
                'first_name' => 'robert',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'robert mice',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 28,
                'create_datetime' => '2026-06-22 19:50:11',
                'update_datetime' => '2026-06-22 19:50:11',
                'id_roles' => 3,
              ),
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\models\\Customers_model.php',
            'line' => 73,
            'function' => 'insert',
            'class' => 'Customers_model',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'last_name' => 'mice',
                'first_name' => 'robert',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'robert mice',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 28,
                'create_datetime' => '2026-06-22 19:50:11',
                'update_datetime' => '2026-06-22 19:50:11',
                'id_roles' => 3,
              ),
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
            'line' => 3,
            'function' => 'save',
            'class' => 'Customers_model',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'last_name' => 'mice',
                'first_name' => 'robert',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'robert mice',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 28,
              ),
            ),
          ),
          7 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          8 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
         'sqlstate' => '42S22',
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 19:50:15 --> JSON exception: {"success":false,"message":"Unknown column 'customField1' in 'field list'","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\drivers\\\\mysqli\\\\mysqli_driver.php',\n    'line' => 301,\n    'function' => 'query',\n    'class' => 'mysqli',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'mice\\', \\'robert\\', \\'America\/Mexico_City\\', \\'robert mice\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 28, \\'2026-06-22 19:50:15\\', \\'2026-06-22 19:50:15\\', 3)',\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_driver.php',\n    'line' => 746,\n    'function' => '_execute',\n    'class' => 'CI_DB_mysqli_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'mice\\', \\'robert\\', \\'America\/Mexico_City\\', \\'robert mice\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 28, \\'2026-06-22 19:50:15\\', \\'2026-06-22 19:50:15\\', 3)',\n    ),\n  ),\n  2 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_driver.php',\n    'line' => 636,\n    'function' => 'simple_query',\n    'class' => 'CI_DB_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'mice\\', \\'robert\\', \\'America\/Mexico_City\\', \\'robert mice\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 28, \\'2026-06-22 19:50:15\\', \\'2026-06-22 19:50:15\\', 3)',\n    ),\n  ),\n  3 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_query_builder.php',\n    'line' => 1742,\n    'function' => 'query',\n    'class' => 'CI_DB_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'mice\\', \\'robert\\', \\'America\/Mexico_City\\', \\'robert mice\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 28, \\'2026-06-22 19:50:15\\', \\'2026-06-22 19:50:15\\', 3)',\n    ),\n  ),\n  4 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\models\\\\Customers_model.php',\n    'line' => 271,\n    'function' => 'insert',\n    'class' => 'CI_DB_query_builder',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'users',\n      1 => \n      array (\n        'last_name' => 'mice',\n        'first_name' => 'robert',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'robert mice',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 28,\n        'create_datetime' => '2026-06-22 19:50:15',\n        'update_datetime' => '2026-06-22 19:50:15',\n        'id_roles' => 3,\n      ),\n    ),\n  ),\n  5 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\models\\\\Customers_model.php',\n    'line' => 73,\n    'function' => 'insert',\n    'class' => 'Customers_model',\n    'type' => '->',\n    'args' => \n    array (\n      0 => \n      array (\n        'last_name' => 'mice',\n        'first_name' => 'robert',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'robert mice',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 28,\n        'create_datetime' => '2026-06-22 19:50:15',\n        'update_datetime' => '2026-06-22 19:50:15',\n        'id_roles' => 3,\n      ),\n    ),\n  ),\n  6 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\controllers\\\\Booking.php',\n    'line' => 3,\n    'function' => 'save',\n    'class' => 'Customers_model',\n    'type' => '->',\n    'args' => \n    array (\n      0 => \n      array (\n        'last_name' => 'mice',\n        'first_name' => 'robert',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'robert mice',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 28,\n      ),\n    ),\n  ),\n  7 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  8 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Unknown column \'customField1\' in \'field list\'","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\drivers\\\\\\\\mysqli\\\\\\\\mysqli_driver.php\',\\n    \'line\' => 301,\\n    \'function\' => \'query\',\\n    \'class\' => \'mysqli\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'mice\\\\\', \\\\\'robert\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'robert mice\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 28, \\\\\'2026-06-22 19:50:15\\\\\', \\\\\'2026-06-22 19:50:15\\\\\', 3)\',\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_driver.php\',\\n    \'line\' => 746,\\n    \'function\' => \'_execute\',\\n    \'class\' => \'CI_DB_mysqli_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'mice\\\\\', \\\\\'robert\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'robert mice\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 28, \\\\\'2026-06-22 19:50:15\\\\\', \\\\\'2026-06-22 19:50:15\\\\\', 3)\',\\n    ),\\n  ),\\n  2 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_driver.php\',\\n    \'line\' => 636,\\n    \'function\' => \'simple_query\',\\n    \'class\' => \'CI_DB_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'mice\\\\\', \\\\\'robert\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'robert mice\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 28, \\\\\'2026-06-22 19:50:15\\\\\', \\\\\'2026-06-22 19:50:15\\\\\', 3)\',\\n    ),\\n  ),\\n  3 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_query_builder.php\',\\n    \'line\' => 1742,\\n    \'function\' => \'query\',\\n    \'class\' => \'CI_DB_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'mice\\\\\', \\\\\'robert\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'robert mice\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 28, \\\\\'2026-06-22 19:50:15\\\\\', \\\\\'2026-06-22 19:50:15\\\\\', 3)\',\\n    ),\\n  ),\\n  4 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\models\\\\\\\\Customers_model.php\',\\n    \'line\' => 271,\\n    \'function\' => \'insert\',\\n    \'class\' => \'CI_DB_query_builder\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'users\',\\n      1 => \\n      array (\\n        \'last_name\' => \'mice\',\\n        \'first_name\' => \'robert\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'robert mice\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 28,\\n        \'create_datetime\' => \'2026-06-22 19:50:15\',\\n        \'update_datetime\' => \'2026-06-22 19:50:15\',\\n        \'id_roles\' => 3,\\n      ),\\n    ),\\n  ),\\n  5 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\models\\\\\\\\Customers_model.php\',\\n    \'line\' => 73,\\n    \'function\' => \'insert\',\\n    \'class\' => \'Customers_model\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \\n      array (\\n        \'last_name\' => \'mice\',\\n        \'first_name\' => \'robert\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'robert mice\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 28,\\n        \'create_datetime\' => \'2026-06-22 19:50:15\',\\n        \'update_datetime\' => \'2026-06-22 19:50:15\',\\n        \'id_roles\' => 3,\\n      ),\\n    ),\\n  ),\\n  6 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\controllers\\\\\\\\Booking.php\',\\n    \'line\' => 3,\\n    \'function\' => \'save\',\\n    \'class\' => \'Customers_model\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \\n      array (\\n        \'last_name\' => \'mice\',\\n        \'first_name\' => \'robert\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'robert mice\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 28,\\n      ),\\n    ),\\n  ),\\n  7 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  8 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 3,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \mysqli_sql_exception::__set_state(array(
         'message' => 'Unknown column \'customField1\' in \'field list\'',
         'string' => '',
         'code' => 1054,
         'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\drivers\\mysqli\\mysqli_driver.php',
         'line' => 301,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\drivers\\mysqli\\mysqli_driver.php',
            'line' => 301,
            'function' => 'query',
            'class' => 'mysqli',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'mice\', \'robert\', \'America/Mexico_City\', \'robert mice\', \'\', \'\', \'\', \'\', \'english\', 28, \'2026-06-22 19:50:15\', \'2026-06-22 19:50:15\', 3)',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_driver.php',
            'line' => 746,
            'function' => '_execute',
            'class' => 'CI_DB_mysqli_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'mice\', \'robert\', \'America/Mexico_City\', \'robert mice\', \'\', \'\', \'\', \'\', \'english\', 28, \'2026-06-22 19:50:15\', \'2026-06-22 19:50:15\', 3)',
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_driver.php',
            'line' => 636,
            'function' => 'simple_query',
            'class' => 'CI_DB_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'mice\', \'robert\', \'America/Mexico_City\', \'robert mice\', \'\', \'\', \'\', \'\', \'english\', 28, \'2026-06-22 19:50:15\', \'2026-06-22 19:50:15\', 3)',
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_query_builder.php',
            'line' => 1742,
            'function' => 'query',
            'class' => 'CI_DB_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'mice\', \'robert\', \'America/Mexico_City\', \'robert mice\', \'\', \'\', \'\', \'\', \'english\', 28, \'2026-06-22 19:50:15\', \'2026-06-22 19:50:15\', 3)',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\models\\Customers_model.php',
            'line' => 271,
            'function' => 'insert',
            'class' => 'CI_DB_query_builder',
            'type' => '->',
            'args' => 
            array (
              0 => 'users',
              1 => 
              array (
                'last_name' => 'mice',
                'first_name' => 'robert',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'robert mice',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 28,
                'create_datetime' => '2026-06-22 19:50:15',
                'update_datetime' => '2026-06-22 19:50:15',
                'id_roles' => 3,
              ),
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\models\\Customers_model.php',
            'line' => 73,
            'function' => 'insert',
            'class' => 'Customers_model',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'last_name' => 'mice',
                'first_name' => 'robert',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'robert mice',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 28,
                'create_datetime' => '2026-06-22 19:50:15',
                'update_datetime' => '2026-06-22 19:50:15',
                'id_roles' => 3,
              ),
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
            'line' => 3,
            'function' => 'save',
            'class' => 'Customers_model',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'last_name' => 'mice',
                'first_name' => 'robert',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'robert mice',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 28,
              ),
            ),
          ),
          7 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          8 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
         'sqlstate' => '42S22',
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 19:51:45 --> JSON exception: {"success":false,"message":"Unknown column 'customField1' in 'field list'","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\drivers\\\\mysqli\\\\mysqli_driver.php',\n    'line' => 301,\n    'function' => 'query',\n    'class' => 'mysqli',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'mcdonals\\', \\'miguel\\', \\'America\/Mexico_City\\', \\'miguel mcdonals\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 29, \\'2026-06-22 19:51:45\\', \\'2026-06-22 19:51:45\\', 3)',\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_driver.php',\n    'line' => 746,\n    'function' => '_execute',\n    'class' => 'CI_DB_mysqli_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'mcdonals\\', \\'miguel\\', \\'America\/Mexico_City\\', \\'miguel mcdonals\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 29, \\'2026-06-22 19:51:45\\', \\'2026-06-22 19:51:45\\', 3)',\n    ),\n  ),\n  2 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_driver.php',\n    'line' => 636,\n    'function' => 'simple_query',\n    'class' => 'CI_DB_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'mcdonals\\', \\'miguel\\', \\'America\/Mexico_City\\', \\'miguel mcdonals\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 29, \\'2026-06-22 19:51:45\\', \\'2026-06-22 19:51:45\\', 3)',\n    ),\n  ),\n  3 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\database\\\\DB_query_builder.php',\n    'line' => 1742,\n    'function' => 'query',\n    'class' => 'CI_DB_driver',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\'mcdonals\\', \\'miguel\\', \\'America\/Mexico_City\\', \\'miguel mcdonals\\', \\'\\', \\'\\', \\'\\', \\'\\', \\'english\\', 29, \\'2026-06-22 19:51:45\\', \\'2026-06-22 19:51:45\\', 3)',\n    ),\n  ),\n  4 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\models\\\\Customers_model.php',\n    'line' => 271,\n    'function' => 'insert',\n    'class' => 'CI_DB_query_builder',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'users',\n      1 => \n      array (\n        'last_name' => 'mcdonals',\n        'first_name' => 'miguel',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'miguel mcdonals',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 29,\n        'create_datetime' => '2026-06-22 19:51:45',\n        'update_datetime' => '2026-06-22 19:51:45',\n        'id_roles' => 3,\n      ),\n    ),\n  ),\n  5 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\models\\\\Customers_model.php',\n    'line' => 73,\n    'function' => 'insert',\n    'class' => 'Customers_model',\n    'type' => '->',\n    'args' => \n    array (\n      0 => \n      array (\n        'last_name' => 'mcdonals',\n        'first_name' => 'miguel',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'miguel mcdonals',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 29,\n        'create_datetime' => '2026-06-22 19:51:45',\n        'update_datetime' => '2026-06-22 19:51:45',\n        'id_roles' => 3,\n      ),\n    ),\n  ),\n  6 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\application\\\\controllers\\\\Booking.php',\n    'line' => 3,\n    'function' => 'save',\n    'class' => 'Customers_model',\n    'type' => '->',\n    'args' => \n    array (\n      0 => \n      array (\n        'last_name' => 'mcdonals',\n        'first_name' => 'miguel',\n        'timezone' => 'America\/Mexico_City',\n        'custom_field_1' => 'miguel mcdonals',\n        'address' => '',\n        'city' => '',\n        'zip_code' => '',\n        'phone_number' => '',\n        'language' => 'english',\n        'customField1' => 29,\n      ),\n    ),\n  ),\n  7 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  8 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Unknown column \'customField1\' in \'field list\'","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\drivers\\\\\\\\mysqli\\\\\\\\mysqli_driver.php\',\\n    \'line\' => 301,\\n    \'function\' => \'query\',\\n    \'class\' => \'mysqli\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'mcdonals\\\\\', \\\\\'miguel\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'miguel mcdonals\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 29, \\\\\'2026-06-22 19:51:45\\\\\', \\\\\'2026-06-22 19:51:45\\\\\', 3)\',\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_driver.php\',\\n    \'line\' => 746,\\n    \'function\' => \'_execute\',\\n    \'class\' => \'CI_DB_mysqli_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'mcdonals\\\\\', \\\\\'miguel\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'miguel mcdonals\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 29, \\\\\'2026-06-22 19:51:45\\\\\', \\\\\'2026-06-22 19:51:45\\\\\', 3)\',\\n    ),\\n  ),\\n  2 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_driver.php\',\\n    \'line\' => 636,\\n    \'function\' => \'simple_query\',\\n    \'class\' => \'CI_DB_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'mcdonals\\\\\', \\\\\'miguel\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'miguel mcdonals\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 29, \\\\\'2026-06-22 19:51:45\\\\\', \\\\\'2026-06-22 19:51:45\\\\\', 3)\',\\n    ),\\n  ),\\n  3 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\database\\\\\\\\DB_query_builder.php\',\\n    \'line\' => 1742,\\n    \'function\' => \'query\',\\n    \'class\' => \'CI_DB_driver\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\\\\\'mcdonals\\\\\', \\\\\'miguel\\\\\', \\\\\'America\\/Mexico_City\\\\\', \\\\\'miguel mcdonals\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'\\\\\', \\\\\'english\\\\\', 29, \\\\\'2026-06-22 19:51:45\\\\\', \\\\\'2026-06-22 19:51:45\\\\\', 3)\',\\n    ),\\n  ),\\n  4 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\models\\\\\\\\Customers_model.php\',\\n    \'line\' => 271,\\n    \'function\' => \'insert\',\\n    \'class\' => \'CI_DB_query_builder\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'users\',\\n      1 => \\n      array (\\n        \'last_name\' => \'mcdonals\',\\n        \'first_name\' => \'miguel\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'miguel mcdonals\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 29,\\n        \'create_datetime\' => \'2026-06-22 19:51:45\',\\n        \'update_datetime\' => \'2026-06-22 19:51:45\',\\n        \'id_roles\' => 3,\\n      ),\\n    ),\\n  ),\\n  5 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\models\\\\\\\\Customers_model.php\',\\n    \'line\' => 73,\\n    \'function\' => \'insert\',\\n    \'class\' => \'Customers_model\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \\n      array (\\n        \'last_name\' => \'mcdonals\',\\n        \'first_name\' => \'miguel\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'miguel mcdonals\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 29,\\n        \'create_datetime\' => \'2026-06-22 19:51:45\',\\n        \'update_datetime\' => \'2026-06-22 19:51:45\',\\n        \'id_roles\' => 3,\\n      ),\\n    ),\\n  ),\\n  6 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\application\\\\\\\\controllers\\\\\\\\Booking.php\',\\n    \'line\' => 3,\\n    \'function\' => \'save\',\\n    \'class\' => \'Customers_model\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \\n      array (\\n        \'last_name\' => \'mcdonals\',\\n        \'first_name\' => \'miguel\',\\n        \'timezone\' => \'America\\/Mexico_City\',\\n        \'custom_field_1\' => \'miguel mcdonals\',\\n        \'address\' => \'\',\\n        \'city\' => \'\',\\n        \'zip_code\' => \'\',\\n        \'phone_number\' => \'\',\\n        \'language\' => \'english\',\\n        \'customField1\' => 29,\\n      ),\\n    ),\\n  ),\\n  7 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  8 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 3,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \mysqli_sql_exception::__set_state(array(
         'message' => 'Unknown column \'customField1\' in \'field list\'',
         'string' => '',
         'code' => 1054,
         'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\drivers\\mysqli\\mysqli_driver.php',
         'line' => 301,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\drivers\\mysqli\\mysqli_driver.php',
            'line' => 301,
            'function' => 'query',
            'class' => 'mysqli',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'mcdonals\', \'miguel\', \'America/Mexico_City\', \'miguel mcdonals\', \'\', \'\', \'\', \'\', \'english\', 29, \'2026-06-22 19:51:45\', \'2026-06-22 19:51:45\', 3)',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_driver.php',
            'line' => 746,
            'function' => '_execute',
            'class' => 'CI_DB_mysqli_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'mcdonals\', \'miguel\', \'America/Mexico_City\', \'miguel mcdonals\', \'\', \'\', \'\', \'\', \'english\', 29, \'2026-06-22 19:51:45\', \'2026-06-22 19:51:45\', 3)',
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_driver.php',
            'line' => 636,
            'function' => 'simple_query',
            'class' => 'CI_DB_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'mcdonals\', \'miguel\', \'America/Mexico_City\', \'miguel mcdonals\', \'\', \'\', \'\', \'\', \'english\', 29, \'2026-06-22 19:51:45\', \'2026-06-22 19:51:45\', 3)',
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\database\\DB_query_builder.php',
            'line' => 1742,
            'function' => 'query',
            'class' => 'CI_DB_driver',
            'type' => '->',
            'args' => 
            array (
              0 => 'INSERT INTO `ea_users` (`last_name`, `first_name`, `timezone`, `custom_field_1`, `address`, `city`, `zip_code`, `phone_number`, `language`, `customField1`, `create_datetime`, `update_datetime`, `id_roles`) VALUES (\'mcdonals\', \'miguel\', \'America/Mexico_City\', \'miguel mcdonals\', \'\', \'\', \'\', \'\', \'english\', 29, \'2026-06-22 19:51:45\', \'2026-06-22 19:51:45\', 3)',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\models\\Customers_model.php',
            'line' => 271,
            'function' => 'insert',
            'class' => 'CI_DB_query_builder',
            'type' => '->',
            'args' => 
            array (
              0 => 'users',
              1 => 
              array (
                'last_name' => 'mcdonals',
                'first_name' => 'miguel',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'miguel mcdonals',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 29,
                'create_datetime' => '2026-06-22 19:51:45',
                'update_datetime' => '2026-06-22 19:51:45',
                'id_roles' => 3,
              ),
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\models\\Customers_model.php',
            'line' => 73,
            'function' => 'insert',
            'class' => 'Customers_model',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'last_name' => 'mcdonals',
                'first_name' => 'miguel',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'miguel mcdonals',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 29,
                'create_datetime' => '2026-06-22 19:51:45',
                'update_datetime' => '2026-06-22 19:51:45',
                'id_roles' => 3,
              ),
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
            'line' => 3,
            'function' => 'save',
            'class' => 'Customers_model',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'last_name' => 'mcdonals',
                'first_name' => 'miguel',
                'timezone' => 'America/Mexico_City',
                'custom_field_1' => 'miguel mcdonals',
                'address' => '',
                'city' => '',
                'zip_code' => '',
                'phone_number' => '',
                'language' => 'english',
                'customField1' => 29,
              ),
            ),
          ),
          7 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          8 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
         'sqlstate' => '42S22',
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 19:56:39 --> JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\u00eda de hoy. Intenta con otra clase o vuelve ma\u00f1ana.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\\u00eda de hoy. Intenta con otra clase o vuelve ma\\u00f1ana.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 12,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'Ya reservaste esta clase para el día de hoy. Intenta con otra clase o vuelve mañana.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
         'line' => 12,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 19:59:50 --> JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\u00eda de hoy. Intenta con otra clase o vuelve ma\u00f1ana.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\\u00eda de hoy. Intenta con otra clase o vuelve ma\\u00f1ana.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 12,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'Ya reservaste esta clase para el día de hoy. Intenta con otra clase o vuelve mañana.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
         'line' => 12,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 20:00:29 --> JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\u00eda de hoy. Intenta con otra clase o vuelve ma\u00f1ana.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\\u00eda de hoy. Intenta con otra clase o vuelve ma\\u00f1ana.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 12,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'Ya reservaste esta clase para el día de hoy. Intenta con otra clase o vuelve mañana.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
         'line' => 12,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 20:00:45 --> JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\u00eda de hoy. Intenta con otra clase o vuelve ma\u00f1ana.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\\u00eda de hoy. Intenta con otra clase o vuelve ma\\u00f1ana.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 12,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'Ya reservaste esta clase para el día de hoy. Intenta con otra clase o vuelve mañana.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
         'line' => 12,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 20:04:51 --> JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\u00eda de hoy. Intenta con otra clase o vuelve ma\u00f1ana.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\\u00eda de hoy. Intenta con otra clase o vuelve ma\\u00f1ana.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 237,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'Ya reservaste esta clase para el día de hoy. Intenta con otra clase o vuelve mañana.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
         'line' => 216,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 20:04:57 --> JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\u00eda de hoy. Intenta con otra clase o vuelve ma\u00f1ana.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\\u00eda de hoy. Intenta con otra clase o vuelve ma\\u00f1ana.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 237,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'Ya reservaste esta clase para el día de hoy. Intenta con otra clase o vuelve mañana.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
         'line' => 216,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 20:05:11 --> JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\u00eda de hoy. Intenta con otra clase o vuelve ma\u00f1ana.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\\u00eda de hoy. Intenta con otra clase o vuelve ma\\u00f1ana.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 237,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'Ya reservaste esta clase para el día de hoy. Intenta con otra clase o vuelve mañana.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
         'line' => 216,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 20:06:17 --> JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\u00eda de hoy. Intenta con otra clase o vuelve ma\u00f1ana.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\\u00eda de hoy. Intenta con otra clase o vuelve ma\\u00f1ana.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 237,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'Ya reservaste esta clase para el día de hoy. Intenta con otra clase o vuelve mañana.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
         'line' => 216,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 20:07:21 --> JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\u00eda de hoy. Intenta con otra clase o vuelve ma\u00f1ana.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\\u00eda de hoy. Intenta con otra clase o vuelve ma\\u00f1ana.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 237,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'Ya reservaste esta clase para el día de hoy. Intenta con otra clase o vuelve mañana.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
         'line' => 216,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 20:13:05 --> JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\u00eda de hoy. Intenta con otra clase o vuelve ma\u00f1ana.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\\u00eda de hoy. Intenta con otra clase o vuelve ma\\u00f1ana.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 237,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'Ya reservaste esta clase para el día de hoy. Intenta con otra clase o vuelve mañana.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
         'line' => 216,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 20:14:56 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\Lang.php',
    'line' => 197,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Could not find the language line "trigger_sync_hint"',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\language_helper.php',
    'line' => 31,
    'function' => 'line',
    'class' => 'CI_Lang',
    'type' => '->',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-06-22 20:22:24 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\Lang.php',
    'line' => 197,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Could not find the language line "trigger_sync_hint"',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\language_helper.php',
    'line' => 31,
    'function' => 'line',
    'class' => 'CI_Lang',
    'type' => '->',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-06-22 20:25:15 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\Lang.php',
    'line' => 197,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Could not find the language line "trigger_sync_hint"',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\language_helper.php',
    'line' => 31,
    'function' => 'line',
    'class' => 'CI_Lang',
    'type' => '->',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-06-22 22:37:59 --> JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\u00eda de hoy. Intenta con otra clase o vuelve ma\u00f1ana.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\\u00eda de hoy. Intenta con otra clase o vuelve ma\\u00f1ana.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 237,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'Ya reservaste esta clase para el día de hoy. Intenta con otra clase o vuelve mañana.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
         'line' => 216,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 22:38:41 --> JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\u00eda de hoy. Intenta con otra clase o vuelve ma\u00f1ana.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\\u00eda de hoy. Intenta con otra clase o vuelve ma\\u00f1ana.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 237,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'Ya reservaste esta clase para el día de hoy. Intenta con otra clase o vuelve mañana.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
         'line' => 216,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 22:38:54 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\Lang.php',
    'line' => 197,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Could not find the language line "trigger_sync_hint"',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\language_helper.php',
    'line' => 31,
    'function' => 'line',
    'class' => 'CI_Lang',
    'type' => '->',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-06-22 23:19:07 --> JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\u00eda de hoy. Intenta con otra clase o vuelve ma\u00f1ana.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\\u00eda de hoy. Intenta con otra clase o vuelve ma\\u00f1ana.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 240,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'Ya reservaste esta clase para el día de hoy. Intenta con otra clase o vuelve mañana.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
         'line' => 206,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 23:21:07 --> JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\u00eda de hoy. Intenta con otra clase o vuelve ma\u00f1ana.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\\u00eda de hoy. Intenta con otra clase o vuelve ma\\u00f1ana.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 240,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'Ya reservaste esta clase para el día de hoy. Intenta con otra clase o vuelve mañana.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
         'line' => 206,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 23:21:32 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\Lang.php',
    'line' => 197,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Could not find the language line "trigger_sync_hint"',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\language_helper.php',
    'line' => 31,
    'function' => 'line',
    'class' => 'CI_Lang',
    'type' => '->',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-06-22 23:21:45 --> JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\u00eda de hoy. Intenta con otra clase o vuelve ma\u00f1ana.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\\u00eda de hoy. Intenta con otra clase o vuelve ma\\u00f1ana.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 240,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'Ya reservaste esta clase para el día de hoy. Intenta con otra clase o vuelve mañana.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
         'line' => 206,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 23:21:56 --> JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\u00eda de hoy. Intenta con otra clase o vuelve ma\u00f1ana.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'register',\n    'class' => 'Booking',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 373,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Ya reservaste esta clase para el d\\u00eda de hoy. Intenta con otra clase o vuelve ma\\u00f1ana.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'register\',\\n    \'class\' => \'Booking\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 373,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
    'line' => 240,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'Ya reservaste esta clase para el día de hoy. Intenta con otra clase o vuelve mañana.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Booking.php',
         'line' => 206,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 373,
            'args' => 
            array (
              0 => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'register',
    'class' => 'Booking',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-22 23:26:27 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\Lang.php',
    'line' => 197,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Could not find the language line "trigger_sync_hint"',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\language_helper.php',
    'line' => 31,
    'function' => 'line',
    'class' => 'CI_Lang',
    'type' => '->',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-06-22 23:27:45 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\Lang.php',
    'line' => 197,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Could not find the language line "trigger_sync_hint"',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\language_helper.php',
    'line' => 31,
    'function' => 'line',
    'class' => 'CI_Lang',
    'type' => '->',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-06-22 23:28:31 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\Lang.php',
    'line' => 197,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Could not find the language line "trigger_sync_hint"',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\language_helper.php',
    'line' => 31,
    'function' => 'line',
    'class' => 'CI_Lang',
    'type' => '->',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-06-22 23:28:34 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\Lang.php',
    'line' => 197,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Could not find the language line "trigger_sync_hint"',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\language_helper.php',
    'line' => 31,
    'function' => 'line',
    'class' => 'CI_Lang',
    'type' => '->',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-06-22 23:29:05 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\Lang.php',
    'line' => 197,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Could not find the language line "trigger_sync_hint"',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\language_helper.php',
    'line' => 31,
    'function' => 'line',
    'class' => 'CI_Lang',
    'type' => '->',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-06-22 23:29:47 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\Lang.php',
    'line' => 197,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Could not find the language line "trigger_sync_hint"',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\language_helper.php',
    'line' => 31,
    'function' => 'line',
    'class' => 'CI_Lang',
    'type' => '->',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-06-22 23:31:10 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\Lang.php',
    'line' => 197,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Could not find the language line "trigger_sync_hint"',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\language_helper.php',
    'line' => 31,
    'function' => 'line',
    'class' => 'CI_Lang',
    'type' => '->',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-06-22 23:31:37 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\Lang.php',
    'line' => 197,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Could not find the language line "trigger_sync_hint"',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\language_helper.php',
    'line' => 31,
    'function' => 'line',
    'class' => 'CI_Lang',
    'type' => '->',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-06-22 23:32:11 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\Lang.php',
    'line' => 197,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Could not find the language line "trigger_sync_hint"',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\language_helper.php',
    'line' => 31,
    'function' => 'line',
    'class' => 'CI_Lang',
    'type' => '->',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-06-22 23:32:39 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\Lang.php',
    'line' => 197,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Could not find the language line "trigger_sync_hint"',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\language_helper.php',
    'line' => 31,
    'function' => 'line',
    'class' => 'CI_Lang',
    'type' => '->',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
