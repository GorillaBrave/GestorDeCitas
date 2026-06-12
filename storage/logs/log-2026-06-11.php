<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-06-11 18:00:59 --> Could not find the language line "trigger_sync_hint" Trace: array (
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
ERROR - 2026-06-11 18:24:17 --> JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'get_calendar_appointments',\n    'class' => 'Calendar',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 372,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'get_calendar_appointments\',\\n    \'class\' => \'Calendar\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 372,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Calendar.php',
    'line' => 806,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'You do not have the required permissions for this task.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Calendar.php',
         'line' => 652,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'get_calendar_appointments',
            'class' => 'Calendar',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 372,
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
    'function' => 'get_calendar_appointments',
    'class' => 'Calendar',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-11 18:25:18 --> JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'get_calendar_appointments',\n    'class' => 'Calendar',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 372,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'get_calendar_appointments\',\\n    \'class\' => \'Calendar\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 372,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Calendar.php',
    'line' => 806,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'You do not have the required permissions for this task.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Calendar.php',
         'line' => 652,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'get_calendar_appointments',
            'class' => 'Calendar',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 372,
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
    'function' => 'get_calendar_appointments',
    'class' => 'Calendar',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-11 18:26:19 --> JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'get_calendar_appointments',\n    'class' => 'Calendar',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 372,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'get_calendar_appointments\',\\n    \'class\' => \'Calendar\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 372,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Calendar.php',
    'line' => 806,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'You do not have the required permissions for this task.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Calendar.php',
         'line' => 652,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'get_calendar_appointments',
            'class' => 'Calendar',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 372,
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
    'function' => 'get_calendar_appointments',
    'class' => 'Calendar',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-11 18:27:21 --> JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'get_calendar_appointments',\n    'class' => 'Calendar',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 372,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'get_calendar_appointments\',\\n    \'class\' => \'Calendar\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 372,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Calendar.php',
    'line' => 806,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'You do not have the required permissions for this task.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Calendar.php',
         'line' => 652,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'get_calendar_appointments',
            'class' => 'Calendar',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 372,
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
    'function' => 'get_calendar_appointments',
    'class' => 'Calendar',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-11 18:28:21 --> JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'get_calendar_appointments',\n    'class' => 'Calendar',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\index.php',\n    'line' => 372,\n    'args' => \n    array (\n      0 => 'C:\\\\laragon\\\\www\\\\easyappointment\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'get_calendar_appointments\',\\n    \'class\' => \'Calendar\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\index.php\',\\n    \'line\' => 372,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\laragon\\\\\\\\www\\\\\\\\easyappointment\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Calendar.php',
    'line' => 806,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'You do not have the required permissions for this task.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\laragon\\www\\easyappointment\\application\\controllers\\Calendar.php',
         'line' => 652,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'get_calendar_appointments',
            'class' => 'Calendar',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\laragon\\www\\easyappointment\\index.php',
            'line' => 372,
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
    'function' => 'get_calendar_appointments',
    'class' => 'Calendar',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-06-11 22:55:06 --> Could not find the language line "trigger_sync_hint" Trace: array (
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
