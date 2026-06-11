<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-05-06 00:05:51 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Lang.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\language_helper.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-05-06 00:10:47 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Lang.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\language_helper.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-05-06 00:11:34 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Lang.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\language_helper.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-05-06 00:11:38 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Lang.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\language_helper.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-05-06 00:37:03 --> Notifications - Could not email appointment-saved to provider (7) : Could not instantiate mail function. Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 352,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Notifications - Could not email appointment-saved to provider (7) : Could not instantiate mail function.',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 129,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 00:37:01 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs
Content-Type: multipart/alternative;
 boundary="b2=_9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs"

--b2=_9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 10:30 am                
            
            
                
                    Final                
                
                    06/05/2026 11:00 am
                
            
            
                
                    Zona horaria                
                
                    Mexico_City (-6:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    enrique claro                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/OGNDeIs5lXt8        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 10:30 am                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 11:00 am
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Mexico_City (-6:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    enrique claro                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/OGNDeIs5lXt8" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/OGNDeIs5lXt8        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs--

--b1=_9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLThmMTRlNDVmY2VlYTE2N2E1YTM2ZGVkZDRiZWEyNTQzDQpEVFNUQVJUOjIw
MjYwNTA2VDE2MzAwMFoNCkRURU5EOjIwMjYwNTA2VDE3MDAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogZW5yaXF1ZSBjbGFyb1xuRGly
ZWNjacOzbg0KICBkZSBFLW1haWw6IFxuTsO6bWVybyBkZSB0ZWzDqWZvbm86IFxuRG9taWNpbGlv
OiBcbkNpdWRhZDogXG5Dw7NkaWdvIHANCiBvc3RhbDogXG5cbk5vdGFzXG5cbg0KTE9DQVRJT046
U2FsYSBTdXBlcmlvcg0KRFRTVEFNUDoyMDI2MDUwNVQyMjM3MDFaDQpBVFRFTkRFRTtDVVRZUEU9
SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVEUy1BQ1RJT047DQog
UlNWUD1UUlVFO0NOPWVucmlxdWUgY2xhcm86DQpBVFRFTkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtS
T0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1BQ0NFUFRFRDtSU1ZQDQogPUZBTFNFO0NOPUpv
ZWwgTXXDsW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KT1JHQU5JWkVSO0NOPUpvZWwgTXXD
sW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KQkVHSU46VkFMQVJNDQpUUklHR0VSO1ZBTFVF
PURBVEUtVElNRToyMDI2MDUwNlQxNjE1MDBaDQpBQ1RJT046RU1BSUwNClNVTU1BUlk6QWxhcm0g
bm90aWZpY2F0aW9uDQpERVNDUklQVElPTjpUaGlzIGlzIGFuIGV2ZW50IHJlbWluZGVyDQpBVFRF
TkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVE
Uy1BQ1RJT047DQogUlNWUD1UUlVFO0NOPWVucmlxdWUgY2xhcm86DQpFTkQ6VkFMQVJNDQpCRUdJ
TjpWQUxBUk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE1MzAwMFoNCkFDVElP
TjpFTUFJTA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMg
YW4gZXZlbnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBB
UlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049ZW5yaXF1ZSBj
bGFybzoNCkVORDpWQUxBUk0NCkVORDpWRVZFTlQNCkVORDpWQ0FMRU5EQVINCg==

--b1=_9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 115,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 7,
                'create_datetime' => '2026-05-06 00:37:00',
                'update_datetime' => '2026-05-06 00:37:00',
                'book_datetime' => '2026-05-06 00:37:00',
                'start_datetime' => '2026-05-06 10:30:00',
                'end_datetime' => '2026-05-06 11:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'OGNDeIs5lXt8',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 11,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 11,
                'create_datetime' => '2026-05-06 00:37:00',
                'update_datetime' => '2026-05-06 00:37:00',
                'first_name' => 'enrique',
                'last_name' => 'claro',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'enrique claro',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/OGNDeIs5lXt8',
              8 => 'kakta@live.com.mx',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-8f14e45fceea167a5a36dedd4bea2543
DTSTART:20260506T163000Z
DTEND:20260506T170000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: enrique claro\\nDirección
  de E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo p
 ostal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260505T223701Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=enrique claro:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T161500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=enrique claro:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T153000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=enrique claro:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'America/Mexico_City',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 7,
                'create_datetime' => '2026-05-06 00:37:00',
                'update_datetime' => '2026-05-06 00:37:00',
                'book_datetime' => '2026-05-06 00:37:00',
                'start_datetime' => '2026-05-06 10:30:00',
                'end_datetime' => '2026-05-06 11:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'OGNDeIs5lXt8',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 11,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 11,
                'create_datetime' => '2026-05-06 00:37:00',
                'update_datetime' => '2026-05-06 00:37:00',
                'first_name' => 'enrique',
                'last_name' => 'claro',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'enrique claro',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 358,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to provider',
      2 => 7,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 7,
        'create_datetime' => '2026-05-06 00:37:00',
        'update_datetime' => '2026-05-06 00:37:00',
        'book_datetime' => '2026-05-06 00:37:00',
        'start_datetime' => '2026-05-06 10:30:00',
        'end_datetime' => '2026-05-06 11:00:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => 'OGNDeIs5lXt8',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 11,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 11,
        'create_datetime' => '2026-05-06 00:37:00',
        'update_datetime' => '2026-05-06 00:37:00',
        'first_name' => 'enrique',
        'last_name' => 'claro',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'enrique claro',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 00:37:03 --> #0 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1689): PHPMailer\PHPMailer\PHPMailer->mailSend('Date: Wed, 6 Ma...', '--b1=_9HfFg9ExZ...')
#1 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#2 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#3 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Notifications.php(115): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, 'Se ha agendado ...', 'Haga clic en la...', 'http://localhos...', 'kakta@live.com....', 'BEGIN:VCALENDAR...', 'America/Mexico_...')
#4 C:\xampp\htdocs\easyappointments-1.5.2\application\controllers\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\xampp\htdocs\easyappointments-1.5.2\system\core\CodeIgniter.php(481): Booking->register()
#6 C:\xampp\htdocs\easyappointments-1.5.2\index.php(358): require_once('C:\\xampp\\htdocs...')
#7 {main} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 356,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '#0 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1689): PHPMailer\\PHPMailer\\PHPMailer->mailSend(\'Date: Wed, 6 Ma...\', \'--b1=_9HfFg9ExZ...\')
#1 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1521): PHPMailer\\PHPMailer\\PHPMailer->postSend()
#2 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php(119): PHPMailer\\PHPMailer\\PHPMailer->send()
#3 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php(115): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, \'Se ha agendado ...\', \'Haga clic en la...\', \'http://localhos...\', \'kakta@live.com....\', \'BEGIN:VCALENDAR...\', \'America/Mexico_...\')
#4 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php(481): Booking->register()
#6 C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php(358): require_once(\'C:\\\\xampp\\\\htdocs...\')
#7 {main}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 129,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 00:37:01 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs
Content-Type: multipart/alternative;
 boundary="b2=_9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs"

--b2=_9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 10:30 am                
            
            
                
                    Final                
                
                    06/05/2026 11:00 am
                
            
            
                
                    Zona horaria                
                
                    Mexico_City (-6:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    enrique claro                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/OGNDeIs5lXt8        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 10:30 am                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 11:00 am
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Mexico_City (-6:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    enrique claro                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/OGNDeIs5lXt8" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/OGNDeIs5lXt8        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs--

--b1=_9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLThmMTRlNDVmY2VlYTE2N2E1YTM2ZGVkZDRiZWEyNTQzDQpEVFNUQVJUOjIw
MjYwNTA2VDE2MzAwMFoNCkRURU5EOjIwMjYwNTA2VDE3MDAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogZW5yaXF1ZSBjbGFyb1xuRGly
ZWNjacOzbg0KICBkZSBFLW1haWw6IFxuTsO6bWVybyBkZSB0ZWzDqWZvbm86IFxuRG9taWNpbGlv
OiBcbkNpdWRhZDogXG5Dw7NkaWdvIHANCiBvc3RhbDogXG5cbk5vdGFzXG5cbg0KTE9DQVRJT046
U2FsYSBTdXBlcmlvcg0KRFRTVEFNUDoyMDI2MDUwNVQyMjM3MDFaDQpBVFRFTkRFRTtDVVRZUEU9
SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVEUy1BQ1RJT047DQog
UlNWUD1UUlVFO0NOPWVucmlxdWUgY2xhcm86DQpBVFRFTkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtS
T0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1BQ0NFUFRFRDtSU1ZQDQogPUZBTFNFO0NOPUpv
ZWwgTXXDsW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KT1JHQU5JWkVSO0NOPUpvZWwgTXXD
sW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KQkVHSU46VkFMQVJNDQpUUklHR0VSO1ZBTFVF
PURBVEUtVElNRToyMDI2MDUwNlQxNjE1MDBaDQpBQ1RJT046RU1BSUwNClNVTU1BUlk6QWxhcm0g
bm90aWZpY2F0aW9uDQpERVNDUklQVElPTjpUaGlzIGlzIGFuIGV2ZW50IHJlbWluZGVyDQpBVFRF
TkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVE
Uy1BQ1RJT047DQogUlNWUD1UUlVFO0NOPWVucmlxdWUgY2xhcm86DQpFTkQ6VkFMQVJNDQpCRUdJ
TjpWQUxBUk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE1MzAwMFoNCkFDVElP
TjpFTUFJTA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMg
YW4gZXZlbnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBB
UlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049ZW5yaXF1ZSBj
bGFybzoNCkVORDpWQUxBUk0NCkVORDpWRVZFTlQNCkVORDpWQ0FMRU5EQVINCg==

--b1=_9HfFg9ExZDCPVT4toYwU9CMboKoTrI9xUkySZxFUrcs--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 115,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 7,
                'create_datetime' => '2026-05-06 00:37:00',
                'update_datetime' => '2026-05-06 00:37:00',
                'book_datetime' => '2026-05-06 00:37:00',
                'start_datetime' => '2026-05-06 10:30:00',
                'end_datetime' => '2026-05-06 11:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'OGNDeIs5lXt8',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 11,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 11,
                'create_datetime' => '2026-05-06 00:37:00',
                'update_datetime' => '2026-05-06 00:37:00',
                'first_name' => 'enrique',
                'last_name' => 'claro',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'enrique claro',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/OGNDeIs5lXt8',
              8 => 'kakta@live.com.mx',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-8f14e45fceea167a5a36dedd4bea2543
DTSTART:20260506T163000Z
DTEND:20260506T170000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: enrique claro\\nDirección
  de E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo p
 ostal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260505T223701Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=enrique claro:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T161500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=enrique claro:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T153000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=enrique claro:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'America/Mexico_City',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 7,
                'create_datetime' => '2026-05-06 00:37:00',
                'update_datetime' => '2026-05-06 00:37:00',
                'book_datetime' => '2026-05-06 00:37:00',
                'start_datetime' => '2026-05-06 10:30:00',
                'end_datetime' => '2026-05-06 11:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'OGNDeIs5lXt8',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 11,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 11,
                'create_datetime' => '2026-05-06 00:37:00',
                'update_datetime' => '2026-05-06 00:37:00',
                'first_name' => 'enrique',
                'last_name' => 'claro',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'enrique claro',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 358,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to provider',
      2 => 7,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 7,
        'create_datetime' => '2026-05-06 00:37:00',
        'update_datetime' => '2026-05-06 00:37:00',
        'book_datetime' => '2026-05-06 00:37:00',
        'start_datetime' => '2026-05-06 10:30:00',
        'end_datetime' => '2026-05-06 11:00:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => 'OGNDeIs5lXt8',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 11,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 11,
        'create_datetime' => '2026-05-06 00:37:00',
        'update_datetime' => '2026-05-06 00:37:00',
        'first_name' => 'enrique',
        'last_name' => 'claro',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'enrique claro',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 00:37:05 --> Notifications - Could not email appointment-saved to admin (7) : Could not instantiate mail function. Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 352,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Notifications - Could not email appointment-saved to admin (7) : Could not instantiate mail function.',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 161,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 00:37:03 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q
Content-Type: multipart/alternative;
 boundary="b2=_zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q"

--b2=_zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 6:30 pm                
            
            
                
                    Final                
                
                    06/05/2026 7:00 pm
                
            
            
                
                    Zona horaria                
                
                    Berlin (+1:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    enrique claro                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/OGNDeIs5lXt8        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 6:30 pm                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 7:00 pm
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Berlin (+1:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    enrique claro                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/OGNDeIs5lXt8" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/OGNDeIs5lXt8        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q--

--b1=_zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLThmMTRlNDVmY2VlYTE2N2E1YTM2ZGVkZDRiZWEyNTQzDQpEVFNUQVJUOjIw
MjYwNTA2VDE2MzAwMFoNCkRURU5EOjIwMjYwNTA2VDE3MDAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogZW5yaXF1ZSBjbGFyb1xuRGly
ZWNjacOzbg0KICBkZSBFLW1haWw6IFxuTsO6bWVybyBkZSB0ZWzDqWZvbm86IFxuRG9taWNpbGlv
OiBcbkNpdWRhZDogXG5Dw7NkaWdvIHANCiBvc3RhbDogXG5cbk5vdGFzXG5cbg0KTE9DQVRJT046
U2FsYSBTdXBlcmlvcg0KRFRTVEFNUDoyMDI2MDUwNVQyMjM3MDFaDQpBVFRFTkRFRTtDVVRZUEU9
SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVEUy1BQ1RJT047DQog
UlNWUD1UUlVFO0NOPWVucmlxdWUgY2xhcm86DQpBVFRFTkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtS
T0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1BQ0NFUFRFRDtSU1ZQDQogPUZBTFNFO0NOPUpv
ZWwgTXXDsW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KT1JHQU5JWkVSO0NOPUpvZWwgTXXD
sW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KQkVHSU46VkFMQVJNDQpUUklHR0VSO1ZBTFVF
PURBVEUtVElNRToyMDI2MDUwNlQxNjE1MDBaDQpBQ1RJT046RU1BSUwNClNVTU1BUlk6QWxhcm0g
bm90aWZpY2F0aW9uDQpERVNDUklQVElPTjpUaGlzIGlzIGFuIGV2ZW50IHJlbWluZGVyDQpBVFRF
TkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVE
Uy1BQ1RJT047DQogUlNWUD1UUlVFO0NOPWVucmlxdWUgY2xhcm86DQpFTkQ6VkFMQVJNDQpCRUdJ
TjpWQUxBUk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE1MzAwMFoNCkFDVElP
TjpFTUFJTA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMg
YW4gZXZlbnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBB
UlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049ZW5yaXF1ZSBj
bGFybzoNCkVORDpWQUxBUk0NCkVORDpWRVZFTlQNCkVORDpWQ0FMRU5EQVINCg==

--b1=_zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 147,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 7,
                'create_datetime' => '2026-05-06 00:37:00',
                'update_datetime' => '2026-05-06 00:37:00',
                'book_datetime' => '2026-05-06 00:37:00',
                'start_datetime' => '2026-05-06 18:30:00',
                'end_datetime' => '2026-05-06 19:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'OGNDeIs5lXt8',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 11,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 11,
                'create_datetime' => '2026-05-06 00:37:00',
                'update_datetime' => '2026-05-06 00:37:00',
                'first_name' => 'enrique',
                'last_name' => 'claro',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'enrique claro',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/OGNDeIs5lXt8',
              8 => 'petermarmuz@gmail.com',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-8f14e45fceea167a5a36dedd4bea2543
DTSTART:20260506T163000Z
DTEND:20260506T170000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: enrique claro\\nDirección
  de E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo p
 ostal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260505T223701Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=enrique claro:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T161500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=enrique claro:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T153000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=enrique claro:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'Europe/Berlin',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 7,
                'create_datetime' => '2026-05-06 00:37:00',
                'update_datetime' => '2026-05-06 00:37:00',
                'book_datetime' => '2026-05-06 00:37:00',
                'start_datetime' => '2026-05-06 10:30:00',
                'end_datetime' => '2026-05-06 11:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'OGNDeIs5lXt8',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 11,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 11,
                'create_datetime' => '2026-05-06 00:37:00',
                'update_datetime' => '2026-05-06 00:37:00',
                'first_name' => 'enrique',
                'last_name' => 'claro',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'enrique claro',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 358,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to admin',
      2 => 7,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 7,
        'create_datetime' => '2026-05-06 00:37:00',
        'update_datetime' => '2026-05-06 00:37:00',
        'book_datetime' => '2026-05-06 00:37:00',
        'start_datetime' => '2026-05-06 10:30:00',
        'end_datetime' => '2026-05-06 11:00:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => 'OGNDeIs5lXt8',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 11,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 11,
        'create_datetime' => '2026-05-06 00:37:00',
        'update_datetime' => '2026-05-06 00:37:00',
        'first_name' => 'enrique',
        'last_name' => 'claro',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'enrique claro',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 00:37:05 --> #0 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1689): PHPMailer\PHPMailer\PHPMailer->mailSend('Date: Wed, 6 Ma...', '--b1=_zKDi6U6Af...')
#1 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#2 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#3 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Notifications.php(147): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, 'Se ha agendado ...', 'Haga clic en la...', 'http://localhos...', 'petermarmuz@gma...', 'BEGIN:VCALENDAR...', 'Europe/Berlin')
#4 C:\xampp\htdocs\easyappointments-1.5.2\application\controllers\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\xampp\htdocs\easyappointments-1.5.2\system\core\CodeIgniter.php(481): Booking->register()
#6 C:\xampp\htdocs\easyappointments-1.5.2\index.php(358): require_once('C:\\xampp\\htdocs...')
#7 {main} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 356,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '#0 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1689): PHPMailer\\PHPMailer\\PHPMailer->mailSend(\'Date: Wed, 6 Ma...\', \'--b1=_zKDi6U6Af...\')
#1 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1521): PHPMailer\\PHPMailer\\PHPMailer->postSend()
#2 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php(119): PHPMailer\\PHPMailer\\PHPMailer->send()
#3 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php(147): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, \'Se ha agendado ...\', \'Haga clic en la...\', \'http://localhos...\', \'petermarmuz@gma...\', \'BEGIN:VCALENDAR...\', \'Europe/Berlin\')
#4 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php(481): Booking->register()
#6 C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php(358): require_once(\'C:\\\\xampp\\\\htdocs...\')
#7 {main}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 161,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 00:37:03 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q
Content-Type: multipart/alternative;
 boundary="b2=_zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q"

--b2=_zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 6:30 pm                
            
            
                
                    Final                
                
                    06/05/2026 7:00 pm
                
            
            
                
                    Zona horaria                
                
                    Berlin (+1:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    enrique claro                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/OGNDeIs5lXt8        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 6:30 pm                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 7:00 pm
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Berlin (+1:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    enrique claro                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/OGNDeIs5lXt8" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/OGNDeIs5lXt8        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q--

--b1=_zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLThmMTRlNDVmY2VlYTE2N2E1YTM2ZGVkZDRiZWEyNTQzDQpEVFNUQVJUOjIw
MjYwNTA2VDE2MzAwMFoNCkRURU5EOjIwMjYwNTA2VDE3MDAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogZW5yaXF1ZSBjbGFyb1xuRGly
ZWNjacOzbg0KICBkZSBFLW1haWw6IFxuTsO6bWVybyBkZSB0ZWzDqWZvbm86IFxuRG9taWNpbGlv
OiBcbkNpdWRhZDogXG5Dw7NkaWdvIHANCiBvc3RhbDogXG5cbk5vdGFzXG5cbg0KTE9DQVRJT046
U2FsYSBTdXBlcmlvcg0KRFRTVEFNUDoyMDI2MDUwNVQyMjM3MDFaDQpBVFRFTkRFRTtDVVRZUEU9
SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVEUy1BQ1RJT047DQog
UlNWUD1UUlVFO0NOPWVucmlxdWUgY2xhcm86DQpBVFRFTkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtS
T0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1BQ0NFUFRFRDtSU1ZQDQogPUZBTFNFO0NOPUpv
ZWwgTXXDsW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KT1JHQU5JWkVSO0NOPUpvZWwgTXXD
sW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KQkVHSU46VkFMQVJNDQpUUklHR0VSO1ZBTFVF
PURBVEUtVElNRToyMDI2MDUwNlQxNjE1MDBaDQpBQ1RJT046RU1BSUwNClNVTU1BUlk6QWxhcm0g
bm90aWZpY2F0aW9uDQpERVNDUklQVElPTjpUaGlzIGlzIGFuIGV2ZW50IHJlbWluZGVyDQpBVFRF
TkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVE
Uy1BQ1RJT047DQogUlNWUD1UUlVFO0NOPWVucmlxdWUgY2xhcm86DQpFTkQ6VkFMQVJNDQpCRUdJ
TjpWQUxBUk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE1MzAwMFoNCkFDVElP
TjpFTUFJTA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMg
YW4gZXZlbnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBB
UlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049ZW5yaXF1ZSBj
bGFybzoNCkVORDpWQUxBUk0NCkVORDpWRVZFTlQNCkVORDpWQ0FMRU5EQVINCg==

--b1=_zKDi6U6AfLwIKiVTVNPCFKKwGvNAPdsz2BNYMHY73Q--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 147,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 7,
                'create_datetime' => '2026-05-06 00:37:00',
                'update_datetime' => '2026-05-06 00:37:00',
                'book_datetime' => '2026-05-06 00:37:00',
                'start_datetime' => '2026-05-06 18:30:00',
                'end_datetime' => '2026-05-06 19:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'OGNDeIs5lXt8',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 11,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 11,
                'create_datetime' => '2026-05-06 00:37:00',
                'update_datetime' => '2026-05-06 00:37:00',
                'first_name' => 'enrique',
                'last_name' => 'claro',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'enrique claro',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/OGNDeIs5lXt8',
              8 => 'petermarmuz@gmail.com',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-8f14e45fceea167a5a36dedd4bea2543
DTSTART:20260506T163000Z
DTEND:20260506T170000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: enrique claro\\nDirección
  de E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo p
 ostal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260505T223701Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=enrique claro:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T161500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=enrique claro:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T153000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=enrique claro:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'Europe/Berlin',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 7,
                'create_datetime' => '2026-05-06 00:37:00',
                'update_datetime' => '2026-05-06 00:37:00',
                'book_datetime' => '2026-05-06 00:37:00',
                'start_datetime' => '2026-05-06 10:30:00',
                'end_datetime' => '2026-05-06 11:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'OGNDeIs5lXt8',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 11,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 11,
                'create_datetime' => '2026-05-06 00:37:00',
                'update_datetime' => '2026-05-06 00:37:00',
                'first_name' => 'enrique',
                'last_name' => 'claro',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'enrique claro',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 358,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to admin',
      2 => 7,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 7,
        'create_datetime' => '2026-05-06 00:37:00',
        'update_datetime' => '2026-05-06 00:37:00',
        'book_datetime' => '2026-05-06 00:37:00',
        'start_datetime' => '2026-05-06 10:30:00',
        'end_datetime' => '2026-05-06 11:00:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => 'OGNDeIs5lXt8',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 11,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 11,
        'create_datetime' => '2026-05-06 00:37:00',
        'update_datetime' => '2026-05-06 00:37:00',
        'first_name' => 'enrique',
        'last_name' => 'claro',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'enrique claro',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 00:37:37 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Lang.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\language_helper.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-05-06 01:24:06 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Lang.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\language_helper.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-05-06 01:36:44 --> Notifications - Could not email appointment-saved to provider (8) : Could not instantiate mail function. Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 352,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Notifications - Could not email appointment-saved to provider (8) : Could not instantiate mail function.',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 129,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 01:36:42 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050
Content-Type: multipart/alternative;
 boundary="b2=_ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050"

--b2=_ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 10:30 am                
            
            
                
                    Final                
                
                    06/05/2026 11:00 am
                
            
            
                
                    Zona horaria                
                
                    Mexico_City (-6:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    Juan Escutia                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/N90MvGmgqBWJ        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 10:30 am                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 11:00 am
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Mexico_City (-6:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    Juan Escutia                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/N90MvGmgqBWJ" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/N90MvGmgqBWJ        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050--

--b1=_ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLWM5ZjBmODk1ZmI5OGFiOTE1OWY1MWZkMDI5N2UyMzZkDQpEVFNUQVJUOjIw
MjYwNTA2VDE2MzAwMFoNCkRURU5EOjIwMjYwNTA2VDE3MDAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogSnVhbiBFc2N1dGlhXG5EaXJl
Y2Npw7NuIA0KIGRlIEUtbWFpbDogXG5Ow7ptZXJvIGRlIHRlbMOpZm9ubzogXG5Eb21pY2lsaW86
IFxuQ2l1ZGFkOiBcbkPDs2RpZ28gcG8NCiBzdGFsOiBcblxuTm90YXNcblxuDQpMT0NBVElPTjpT
YWxhIFN1cGVyaW9yDQpEVFNUQU1QOjIwMjYwNTA1VDIzMzY0MloNCkFUVEVOREVFO0NVVFlQRT1J
TkRJVklEVUFMO1JPTEU9UkVRLVBBUlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBS
U1ZQPVRSVUU7Q049SnVhbiBFc2N1dGlhOg0KQVRURU5ERUU7Q1VUWVBFPUlORElWSURVQUw7Uk9M
RT1SRVEtUEFSVElDSVBBTlQ7UEFSVFNUQVQ9QUNDRVBURUQ7UlNWUA0KID1GQUxTRTtDTj1Kb2Vs
IE11w7FvejptYWlsdG86a2FrdGFAbGl2ZS5jb20ubXgNCk9SR0FOSVpFUjtDTj1Kb2VsIE11w7Fv
ejptYWlsdG86a2FrdGFAbGl2ZS5jb20ubXgNCkJFR0lOOlZBTEFSTQ0KVFJJR0dFUjtWQUxVRT1E
QVRFLVRJTUU6MjAyNjA1MDZUMTYxNTAwWg0KQUNUSU9OOkVNQUlMDQpTVU1NQVJZOkFsYXJtIG5v
dGlmaWNhdGlvbg0KREVTQ1JJUFRJT046VGhpcyBpcyBhbiBldmVudCByZW1pbmRlcg0KQVRURU5E
RUU7Q1VUWVBFPUlORElWSURVQUw7Uk9MRT1SRVEtUEFSVElDSVBBTlQ7UEFSVFNUQVQ9TkVFRFMt
QUNUSU9OOw0KIFJTVlA9VFJVRTtDTj1KdWFuIEVzY3V0aWE6DQpFTkQ6VkFMQVJNDQpCRUdJTjpW
QUxBUk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE1MzAwMFoNCkFDVElPTjpF
TUFJTA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMgYW4g
ZXZlbnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBBUlRJ
Q0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049SnVhbiBFc2N1dGlh
Og0KRU5EOlZBTEFSTQ0KRU5EOlZFVkVOVA0KRU5EOlZDQUxFTkRBUg0K

--b1=_ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 115,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 8,
                'create_datetime' => '2026-05-06 01:36:42',
                'update_datetime' => '2026-05-06 01:36:42',
                'book_datetime' => '2026-05-06 01:36:42',
                'start_datetime' => '2026-05-06 10:30:00',
                'end_datetime' => '2026-05-06 11:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'N90MvGmgqBWJ',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 12,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 12,
                'create_datetime' => '2026-05-06 01:36:42',
                'update_datetime' => '2026-05-06 01:36:42',
                'first_name' => 'Juan',
                'last_name' => 'Escutia',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'juan escutia',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/N90MvGmgqBWJ',
              8 => 'kakta@live.com.mx',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-c9f0f895fb98ab9159f51fd0297e236d
DTSTART:20260506T163000Z
DTEND:20260506T170000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: Juan Escutia\\nDirección 
 de E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo po
 stal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260505T233642Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Juan Escutia:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T161500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Juan Escutia:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T153000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Juan Escutia:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'America/Mexico_City',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 8,
                'create_datetime' => '2026-05-06 01:36:42',
                'update_datetime' => '2026-05-06 01:36:42',
                'book_datetime' => '2026-05-06 01:36:42',
                'start_datetime' => '2026-05-06 10:30:00',
                'end_datetime' => '2026-05-06 11:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'N90MvGmgqBWJ',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 12,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 12,
                'create_datetime' => '2026-05-06 01:36:42',
                'update_datetime' => '2026-05-06 01:36:42',
                'first_name' => 'Juan',
                'last_name' => 'Escutia',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'juan escutia',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 358,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to provider',
      2 => 8,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 8,
        'create_datetime' => '2026-05-06 01:36:42',
        'update_datetime' => '2026-05-06 01:36:42',
        'book_datetime' => '2026-05-06 01:36:42',
        'start_datetime' => '2026-05-06 10:30:00',
        'end_datetime' => '2026-05-06 11:00:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => 'N90MvGmgqBWJ',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 12,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 12,
        'create_datetime' => '2026-05-06 01:36:42',
        'update_datetime' => '2026-05-06 01:36:42',
        'first_name' => 'Juan',
        'last_name' => 'Escutia',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'juan escutia',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 01:36:44 --> #0 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1689): PHPMailer\PHPMailer\PHPMailer->mailSend('Date: Wed, 6 Ma...', '--b1=_ax35DLa3N...')
#1 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#2 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#3 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Notifications.php(115): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, 'Se ha agendado ...', 'Haga clic en la...', 'http://localhos...', 'kakta@live.com....', 'BEGIN:VCALENDAR...', 'America/Mexico_...')
#4 C:\xampp\htdocs\easyappointments-1.5.2\application\controllers\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\xampp\htdocs\easyappointments-1.5.2\system\core\CodeIgniter.php(481): Booking->register()
#6 C:\xampp\htdocs\easyappointments-1.5.2\index.php(358): require_once('C:\\xampp\\htdocs...')
#7 {main} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 356,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '#0 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1689): PHPMailer\\PHPMailer\\PHPMailer->mailSend(\'Date: Wed, 6 Ma...\', \'--b1=_ax35DLa3N...\')
#1 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1521): PHPMailer\\PHPMailer\\PHPMailer->postSend()
#2 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php(119): PHPMailer\\PHPMailer\\PHPMailer->send()
#3 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php(115): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, \'Se ha agendado ...\', \'Haga clic en la...\', \'http://localhos...\', \'kakta@live.com....\', \'BEGIN:VCALENDAR...\', \'America/Mexico_...\')
#4 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php(481): Booking->register()
#6 C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php(358): require_once(\'C:\\\\xampp\\\\htdocs...\')
#7 {main}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 129,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 01:36:42 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050
Content-Type: multipart/alternative;
 boundary="b2=_ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050"

--b2=_ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 10:30 am                
            
            
                
                    Final                
                
                    06/05/2026 11:00 am
                
            
            
                
                    Zona horaria                
                
                    Mexico_City (-6:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    Juan Escutia                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/N90MvGmgqBWJ        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 10:30 am                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 11:00 am
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Mexico_City (-6:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    Juan Escutia                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/N90MvGmgqBWJ" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/N90MvGmgqBWJ        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050--

--b1=_ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLWM5ZjBmODk1ZmI5OGFiOTE1OWY1MWZkMDI5N2UyMzZkDQpEVFNUQVJUOjIw
MjYwNTA2VDE2MzAwMFoNCkRURU5EOjIwMjYwNTA2VDE3MDAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogSnVhbiBFc2N1dGlhXG5EaXJl
Y2Npw7NuIA0KIGRlIEUtbWFpbDogXG5Ow7ptZXJvIGRlIHRlbMOpZm9ubzogXG5Eb21pY2lsaW86
IFxuQ2l1ZGFkOiBcbkPDs2RpZ28gcG8NCiBzdGFsOiBcblxuTm90YXNcblxuDQpMT0NBVElPTjpT
YWxhIFN1cGVyaW9yDQpEVFNUQU1QOjIwMjYwNTA1VDIzMzY0MloNCkFUVEVOREVFO0NVVFlQRT1J
TkRJVklEVUFMO1JPTEU9UkVRLVBBUlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBS
U1ZQPVRSVUU7Q049SnVhbiBFc2N1dGlhOg0KQVRURU5ERUU7Q1VUWVBFPUlORElWSURVQUw7Uk9M
RT1SRVEtUEFSVElDSVBBTlQ7UEFSVFNUQVQ9QUNDRVBURUQ7UlNWUA0KID1GQUxTRTtDTj1Kb2Vs
IE11w7FvejptYWlsdG86a2FrdGFAbGl2ZS5jb20ubXgNCk9SR0FOSVpFUjtDTj1Kb2VsIE11w7Fv
ejptYWlsdG86a2FrdGFAbGl2ZS5jb20ubXgNCkJFR0lOOlZBTEFSTQ0KVFJJR0dFUjtWQUxVRT1E
QVRFLVRJTUU6MjAyNjA1MDZUMTYxNTAwWg0KQUNUSU9OOkVNQUlMDQpTVU1NQVJZOkFsYXJtIG5v
dGlmaWNhdGlvbg0KREVTQ1JJUFRJT046VGhpcyBpcyBhbiBldmVudCByZW1pbmRlcg0KQVRURU5E
RUU7Q1VUWVBFPUlORElWSURVQUw7Uk9MRT1SRVEtUEFSVElDSVBBTlQ7UEFSVFNUQVQ9TkVFRFMt
QUNUSU9OOw0KIFJTVlA9VFJVRTtDTj1KdWFuIEVzY3V0aWE6DQpFTkQ6VkFMQVJNDQpCRUdJTjpW
QUxBUk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE1MzAwMFoNCkFDVElPTjpF
TUFJTA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMgYW4g
ZXZlbnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBBUlRJ
Q0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049SnVhbiBFc2N1dGlh
Og0KRU5EOlZBTEFSTQ0KRU5EOlZFVkVOVA0KRU5EOlZDQUxFTkRBUg0K

--b1=_ax35DLa3NBvM39bAOi3Gw9Ujh6PN09JzjJe8FmI050--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 115,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 8,
                'create_datetime' => '2026-05-06 01:36:42',
                'update_datetime' => '2026-05-06 01:36:42',
                'book_datetime' => '2026-05-06 01:36:42',
                'start_datetime' => '2026-05-06 10:30:00',
                'end_datetime' => '2026-05-06 11:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'N90MvGmgqBWJ',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 12,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 12,
                'create_datetime' => '2026-05-06 01:36:42',
                'update_datetime' => '2026-05-06 01:36:42',
                'first_name' => 'Juan',
                'last_name' => 'Escutia',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'juan escutia',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/N90MvGmgqBWJ',
              8 => 'kakta@live.com.mx',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-c9f0f895fb98ab9159f51fd0297e236d
DTSTART:20260506T163000Z
DTEND:20260506T170000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: Juan Escutia\\nDirección 
 de E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo po
 stal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260505T233642Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Juan Escutia:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T161500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Juan Escutia:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T153000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Juan Escutia:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'America/Mexico_City',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 8,
                'create_datetime' => '2026-05-06 01:36:42',
                'update_datetime' => '2026-05-06 01:36:42',
                'book_datetime' => '2026-05-06 01:36:42',
                'start_datetime' => '2026-05-06 10:30:00',
                'end_datetime' => '2026-05-06 11:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'N90MvGmgqBWJ',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 12,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 12,
                'create_datetime' => '2026-05-06 01:36:42',
                'update_datetime' => '2026-05-06 01:36:42',
                'first_name' => 'Juan',
                'last_name' => 'Escutia',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'juan escutia',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 358,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to provider',
      2 => 8,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 8,
        'create_datetime' => '2026-05-06 01:36:42',
        'update_datetime' => '2026-05-06 01:36:42',
        'book_datetime' => '2026-05-06 01:36:42',
        'start_datetime' => '2026-05-06 10:30:00',
        'end_datetime' => '2026-05-06 11:00:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => 'N90MvGmgqBWJ',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 12,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 12,
        'create_datetime' => '2026-05-06 01:36:42',
        'update_datetime' => '2026-05-06 01:36:42',
        'first_name' => 'Juan',
        'last_name' => 'Escutia',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'juan escutia',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 01:36:46 --> Notifications - Could not email appointment-saved to admin (8) : Could not instantiate mail function. Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 352,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Notifications - Could not email appointment-saved to admin (8) : Could not instantiate mail function.',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 161,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 01:36:44 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0
Content-Type: multipart/alternative;
 boundary="b2=_9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0"

--b2=_9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 6:30 pm                
            
            
                
                    Final                
                
                    06/05/2026 7:00 pm
                
            
            
                
                    Zona horaria                
                
                    Berlin (+1:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    Juan Escutia                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/N90MvGmgqBWJ        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 6:30 pm                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 7:00 pm
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Berlin (+1:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    Juan Escutia                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/N90MvGmgqBWJ" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/N90MvGmgqBWJ        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0--

--b1=_9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLWM5ZjBmODk1ZmI5OGFiOTE1OWY1MWZkMDI5N2UyMzZkDQpEVFNUQVJUOjIw
MjYwNTA2VDE2MzAwMFoNCkRURU5EOjIwMjYwNTA2VDE3MDAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogSnVhbiBFc2N1dGlhXG5EaXJl
Y2Npw7NuIA0KIGRlIEUtbWFpbDogXG5Ow7ptZXJvIGRlIHRlbMOpZm9ubzogXG5Eb21pY2lsaW86
IFxuQ2l1ZGFkOiBcbkPDs2RpZ28gcG8NCiBzdGFsOiBcblxuTm90YXNcblxuDQpMT0NBVElPTjpT
YWxhIFN1cGVyaW9yDQpEVFNUQU1QOjIwMjYwNTA1VDIzMzY0MloNCkFUVEVOREVFO0NVVFlQRT1J
TkRJVklEVUFMO1JPTEU9UkVRLVBBUlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBS
U1ZQPVRSVUU7Q049SnVhbiBFc2N1dGlhOg0KQVRURU5ERUU7Q1VUWVBFPUlORElWSURVQUw7Uk9M
RT1SRVEtUEFSVElDSVBBTlQ7UEFSVFNUQVQ9QUNDRVBURUQ7UlNWUA0KID1GQUxTRTtDTj1Kb2Vs
IE11w7FvejptYWlsdG86a2FrdGFAbGl2ZS5jb20ubXgNCk9SR0FOSVpFUjtDTj1Kb2VsIE11w7Fv
ejptYWlsdG86a2FrdGFAbGl2ZS5jb20ubXgNCkJFR0lOOlZBTEFSTQ0KVFJJR0dFUjtWQUxVRT1E
QVRFLVRJTUU6MjAyNjA1MDZUMTYxNTAwWg0KQUNUSU9OOkVNQUlMDQpTVU1NQVJZOkFsYXJtIG5v
dGlmaWNhdGlvbg0KREVTQ1JJUFRJT046VGhpcyBpcyBhbiBldmVudCByZW1pbmRlcg0KQVRURU5E
RUU7Q1VUWVBFPUlORElWSURVQUw7Uk9MRT1SRVEtUEFSVElDSVBBTlQ7UEFSVFNUQVQ9TkVFRFMt
QUNUSU9OOw0KIFJTVlA9VFJVRTtDTj1KdWFuIEVzY3V0aWE6DQpFTkQ6VkFMQVJNDQpCRUdJTjpW
QUxBUk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE1MzAwMFoNCkFDVElPTjpF
TUFJTA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMgYW4g
ZXZlbnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBBUlRJ
Q0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049SnVhbiBFc2N1dGlh
Og0KRU5EOlZBTEFSTQ0KRU5EOlZFVkVOVA0KRU5EOlZDQUxFTkRBUg0K

--b1=_9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 147,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 8,
                'create_datetime' => '2026-05-06 01:36:42',
                'update_datetime' => '2026-05-06 01:36:42',
                'book_datetime' => '2026-05-06 01:36:42',
                'start_datetime' => '2026-05-06 18:30:00',
                'end_datetime' => '2026-05-06 19:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'N90MvGmgqBWJ',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 12,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 12,
                'create_datetime' => '2026-05-06 01:36:42',
                'update_datetime' => '2026-05-06 01:36:42',
                'first_name' => 'Juan',
                'last_name' => 'Escutia',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'juan escutia',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/N90MvGmgqBWJ',
              8 => 'petermarmuz@gmail.com',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-c9f0f895fb98ab9159f51fd0297e236d
DTSTART:20260506T163000Z
DTEND:20260506T170000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: Juan Escutia\\nDirección 
 de E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo po
 stal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260505T233642Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Juan Escutia:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T161500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Juan Escutia:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T153000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Juan Escutia:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'Europe/Berlin',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 8,
                'create_datetime' => '2026-05-06 01:36:42',
                'update_datetime' => '2026-05-06 01:36:42',
                'book_datetime' => '2026-05-06 01:36:42',
                'start_datetime' => '2026-05-06 10:30:00',
                'end_datetime' => '2026-05-06 11:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'N90MvGmgqBWJ',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 12,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 12,
                'create_datetime' => '2026-05-06 01:36:42',
                'update_datetime' => '2026-05-06 01:36:42',
                'first_name' => 'Juan',
                'last_name' => 'Escutia',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'juan escutia',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 358,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to admin',
      2 => 8,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 8,
        'create_datetime' => '2026-05-06 01:36:42',
        'update_datetime' => '2026-05-06 01:36:42',
        'book_datetime' => '2026-05-06 01:36:42',
        'start_datetime' => '2026-05-06 10:30:00',
        'end_datetime' => '2026-05-06 11:00:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => 'N90MvGmgqBWJ',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 12,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 12,
        'create_datetime' => '2026-05-06 01:36:42',
        'update_datetime' => '2026-05-06 01:36:42',
        'first_name' => 'Juan',
        'last_name' => 'Escutia',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'juan escutia',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 01:36:46 --> #0 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1689): PHPMailer\PHPMailer\PHPMailer->mailSend('Date: Wed, 6 Ma...', '--b1=_9I01n9zVT...')
#1 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#2 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#3 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Notifications.php(147): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, 'Se ha agendado ...', 'Haga clic en la...', 'http://localhos...', 'petermarmuz@gma...', 'BEGIN:VCALENDAR...', 'Europe/Berlin')
#4 C:\xampp\htdocs\easyappointments-1.5.2\application\controllers\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\xampp\htdocs\easyappointments-1.5.2\system\core\CodeIgniter.php(481): Booking->register()
#6 C:\xampp\htdocs\easyappointments-1.5.2\index.php(358): require_once('C:\\xampp\\htdocs...')
#7 {main} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 356,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '#0 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1689): PHPMailer\\PHPMailer\\PHPMailer->mailSend(\'Date: Wed, 6 Ma...\', \'--b1=_9I01n9zVT...\')
#1 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1521): PHPMailer\\PHPMailer\\PHPMailer->postSend()
#2 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php(119): PHPMailer\\PHPMailer\\PHPMailer->send()
#3 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php(147): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, \'Se ha agendado ...\', \'Haga clic en la...\', \'http://localhos...\', \'petermarmuz@gma...\', \'BEGIN:VCALENDAR...\', \'Europe/Berlin\')
#4 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php(481): Booking->register()
#6 C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php(358): require_once(\'C:\\\\xampp\\\\htdocs...\')
#7 {main}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 161,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 01:36:44 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0
Content-Type: multipart/alternative;
 boundary="b2=_9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0"

--b2=_9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 6:30 pm                
            
            
                
                    Final                
                
                    06/05/2026 7:00 pm
                
            
            
                
                    Zona horaria                
                
                    Berlin (+1:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    Juan Escutia                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/N90MvGmgqBWJ        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 6:30 pm                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 7:00 pm
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Berlin (+1:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    Juan Escutia                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/N90MvGmgqBWJ" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/N90MvGmgqBWJ        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0--

--b1=_9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLWM5ZjBmODk1ZmI5OGFiOTE1OWY1MWZkMDI5N2UyMzZkDQpEVFNUQVJUOjIw
MjYwNTA2VDE2MzAwMFoNCkRURU5EOjIwMjYwNTA2VDE3MDAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogSnVhbiBFc2N1dGlhXG5EaXJl
Y2Npw7NuIA0KIGRlIEUtbWFpbDogXG5Ow7ptZXJvIGRlIHRlbMOpZm9ubzogXG5Eb21pY2lsaW86
IFxuQ2l1ZGFkOiBcbkPDs2RpZ28gcG8NCiBzdGFsOiBcblxuTm90YXNcblxuDQpMT0NBVElPTjpT
YWxhIFN1cGVyaW9yDQpEVFNUQU1QOjIwMjYwNTA1VDIzMzY0MloNCkFUVEVOREVFO0NVVFlQRT1J
TkRJVklEVUFMO1JPTEU9UkVRLVBBUlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBS
U1ZQPVRSVUU7Q049SnVhbiBFc2N1dGlhOg0KQVRURU5ERUU7Q1VUWVBFPUlORElWSURVQUw7Uk9M
RT1SRVEtUEFSVElDSVBBTlQ7UEFSVFNUQVQ9QUNDRVBURUQ7UlNWUA0KID1GQUxTRTtDTj1Kb2Vs
IE11w7FvejptYWlsdG86a2FrdGFAbGl2ZS5jb20ubXgNCk9SR0FOSVpFUjtDTj1Kb2VsIE11w7Fv
ejptYWlsdG86a2FrdGFAbGl2ZS5jb20ubXgNCkJFR0lOOlZBTEFSTQ0KVFJJR0dFUjtWQUxVRT1E
QVRFLVRJTUU6MjAyNjA1MDZUMTYxNTAwWg0KQUNUSU9OOkVNQUlMDQpTVU1NQVJZOkFsYXJtIG5v
dGlmaWNhdGlvbg0KREVTQ1JJUFRJT046VGhpcyBpcyBhbiBldmVudCByZW1pbmRlcg0KQVRURU5E
RUU7Q1VUWVBFPUlORElWSURVQUw7Uk9MRT1SRVEtUEFSVElDSVBBTlQ7UEFSVFNUQVQ9TkVFRFMt
QUNUSU9OOw0KIFJTVlA9VFJVRTtDTj1KdWFuIEVzY3V0aWE6DQpFTkQ6VkFMQVJNDQpCRUdJTjpW
QUxBUk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE1MzAwMFoNCkFDVElPTjpF
TUFJTA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMgYW4g
ZXZlbnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBBUlRJ
Q0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049SnVhbiBFc2N1dGlh
Og0KRU5EOlZBTEFSTQ0KRU5EOlZFVkVOVA0KRU5EOlZDQUxFTkRBUg0K

--b1=_9I01n9zVTRfEtVhfYa89fHtBQ9L0dlCTcEgfJaxCB0--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 147,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 8,
                'create_datetime' => '2026-05-06 01:36:42',
                'update_datetime' => '2026-05-06 01:36:42',
                'book_datetime' => '2026-05-06 01:36:42',
                'start_datetime' => '2026-05-06 18:30:00',
                'end_datetime' => '2026-05-06 19:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'N90MvGmgqBWJ',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 12,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 12,
                'create_datetime' => '2026-05-06 01:36:42',
                'update_datetime' => '2026-05-06 01:36:42',
                'first_name' => 'Juan',
                'last_name' => 'Escutia',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'juan escutia',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/N90MvGmgqBWJ',
              8 => 'petermarmuz@gmail.com',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-c9f0f895fb98ab9159f51fd0297e236d
DTSTART:20260506T163000Z
DTEND:20260506T170000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: Juan Escutia\\nDirección 
 de E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo po
 stal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260505T233642Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Juan Escutia:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T161500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Juan Escutia:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T153000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Juan Escutia:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'Europe/Berlin',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 8,
                'create_datetime' => '2026-05-06 01:36:42',
                'update_datetime' => '2026-05-06 01:36:42',
                'book_datetime' => '2026-05-06 01:36:42',
                'start_datetime' => '2026-05-06 10:30:00',
                'end_datetime' => '2026-05-06 11:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'N90MvGmgqBWJ',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 12,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 12,
                'create_datetime' => '2026-05-06 01:36:42',
                'update_datetime' => '2026-05-06 01:36:42',
                'first_name' => 'Juan',
                'last_name' => 'Escutia',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'juan escutia',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 358,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to admin',
      2 => 8,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 8,
        'create_datetime' => '2026-05-06 01:36:42',
        'update_datetime' => '2026-05-06 01:36:42',
        'book_datetime' => '2026-05-06 01:36:42',
        'start_datetime' => '2026-05-06 10:30:00',
        'end_datetime' => '2026-05-06 11:00:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => 'N90MvGmgqBWJ',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 12,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 12,
        'create_datetime' => '2026-05-06 01:36:42',
        'update_datetime' => '2026-05-06 01:36:42',
        'first_name' => 'Juan',
        'last_name' => 'Escutia',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'juan escutia',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 01:37:12 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Lang.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\language_helper.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-05-06 01:57:31 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 01:57:35 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 01:57:43 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 01:59:12 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 01:59:34 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 02:00:24 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 02:01:15 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 02:01:26 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 02:01:56 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 02:04:27 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Lang.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\language_helper.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-05-06 02:05:14 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 02:28:27 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 02:28:29 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 02:28:29 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 02:28:30 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 02:28:59 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 02:43:33 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 02:43:37 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 02:43:43 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 02:46:47 --> JSON exception: {"success":false,"message":"Credenciales inv\u00e1lidas proporcionadas, por favor intente nuevamente.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'validate',\n    'class' => 'Login',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\index.php',\n    'line' => 359,\n    'args' => \n    array (\n      0 => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Credenciales inv\\u00e1lidas proporcionadas, por favor intente nuevamente.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'validate\',\\n    \'class\' => \'Login\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\index.php\',\\n    \'line\' => 359,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Login.php',
    'line' => 95,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \InvalidArgumentException::__set_state(array(
         'message' => 'Credenciales inválidas proporcionadas, por favor intente nuevamente.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Login.php',
         'line' => 84,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'validate',
            'class' => 'Login',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 359,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'validate',
    'class' => 'Login',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-05-06 02:46:54 --> 404 Page Not Found: Loginphp/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Loginphp/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Loginphp/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Loginphp/index',
    ),
  ),
)
ERROR - 2026-05-06 02:48:13 --> JSON exception: {"success":false,"message":"Credenciales inv\u00e1lidas proporcionadas, por favor intente nuevamente.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'validate',\n    'class' => 'Login',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\index.php',\n    'line' => 359,\n    'args' => \n    array (\n      0 => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Credenciales inv\\u00e1lidas proporcionadas, por favor intente nuevamente.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'validate\',\\n    \'class\' => \'Login\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\index.php\',\\n    \'line\' => 359,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Login.php',
    'line' => 95,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \InvalidArgumentException::__set_state(array(
         'message' => 'Credenciales inválidas proporcionadas, por favor intente nuevamente.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Login.php',
         'line' => 84,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'validate',
            'class' => 'Login',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 359,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'validate',
    'class' => 'Login',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-05-06 02:48:34 --> JSON exception: {"success":false,"message":"No username value provided.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'perform',\n    'class' => 'Recovery',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\index.php',\n    'line' => 359,\n    'args' => \n    array (\n      0 => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"No username value provided.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'perform\',\\n    \'class\' => \'Recovery\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\index.php\',\\n    \'line\' => 359,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Recovery.php',
    'line' => 88,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \InvalidArgumentException::__set_state(array(
         'message' => 'No username value provided.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Recovery.php',
         'line' => 59,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'perform',
            'class' => 'Recovery',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 359,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'perform',
    'class' => 'Recovery',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-05-06 02:48:54 --> JSON exception: {"success":false,"message":"The user was not found in the database with the provided info.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\application\\\\controllers\\\\Recovery.php',\n    'line' => 68,\n    'function' => 'regenerate_password',\n    'class' => 'Accounts',\n    'type' => '->',\n    'args' => \n    array (\n      0 => 'William Rodriguez',\n      1 => 'petermarmuz@gmail.com',\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'perform',\n    'class' => 'Recovery',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  2 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\index.php',\n    'line' => 359,\n    'args' => \n    array (\n      0 => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"The user was not found in the database with the provided info.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\application\\\\\\\\controllers\\\\\\\\Recovery.php\',\\n    \'line\' => 68,\\n    \'function\' => \'regenerate_password\',\\n    \'class\' => \'Accounts\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n      0 => \'William Rodriguez\',\\n      1 => \'petermarmuz@gmail.com\',\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'perform\',\\n    \'class\' => \'Recovery\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  2 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\index.php\',\\n    \'line\' => 359,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Recovery.php',
    'line' => 88,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'The user was not found in the database with the provided info.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Accounts.php',
         'line' => 132,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Recovery.php',
            'line' => 68,
            'function' => 'regenerate_password',
            'class' => 'Accounts',
            'type' => '->',
            'args' => 
            array (
              0 => 'William Rodriguez',
              1 => 'petermarmuz@gmail.com',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'perform',
            'class' => 'Recovery',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 359,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'perform',
    'class' => 'Recovery',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-05-06 02:51:20 --> 404 Page Not Found: Login4/index Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Exceptions.php',
    'line' => 134,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '404 Page Not Found: Login4/index',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Common.php',
    'line' => 439,
    'function' => 'show_404',
    'class' => 'CI_Exceptions',
    'type' => '->',
    'args' => 
    array (
      0 => 'Login4/index',
      1 => true,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 443,
    'function' => 'show_404',
    'args' => 
    array (
      0 => 'Login4/index',
    ),
  ),
)
ERROR - 2026-05-06 03:03:15 --> JSON exception: {"success":false,"message":"Credenciales inv\u00e1lidas proporcionadas, por favor intente nuevamente.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'validate',\n    'class' => 'Login',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\index.php',\n    'line' => 362,\n    'args' => \n    array (\n      0 => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Credenciales inv\\u00e1lidas proporcionadas, por favor intente nuevamente.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'validate\',\\n    \'class\' => \'Login\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\index.php\',\\n    \'line\' => 362,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Login.php',
    'line' => 95,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \InvalidArgumentException::__set_state(array(
         'message' => 'Credenciales inválidas proporcionadas, por favor intente nuevamente.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Login.php',
         'line' => 84,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'validate',
            'class' => 'Login',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 362,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'validate',
    'class' => 'Login',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-05-06 03:03:19 --> JSON exception: {"success":false,"message":"Credenciales inv\u00e1lidas proporcionadas, por favor intente nuevamente.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'validate',\n    'class' => 'Login',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\index.php',\n    'line' => 362,\n    'args' => \n    array (\n      0 => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"Credenciales inv\\u00e1lidas proporcionadas, por favor intente nuevamente.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'validate\',\\n    \'class\' => \'Login\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\index.php\',\\n    \'line\' => 362,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Login.php',
    'line' => 95,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \InvalidArgumentException::__set_state(array(
         'message' => 'Credenciales inválidas proporcionadas, por favor intente nuevamente.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Login.php',
         'line' => 84,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'validate',
            'class' => 'Login',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 362,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'validate',
    'class' => 'Login',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-05-06 03:17:37 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Lang.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\language_helper.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-05-06 03:21:34 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Lang.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\language_helper.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-05-06 03:23:35 --> JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'get_calendar_appointments',\n    'class' => 'Calendar',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\index.php',\n    'line' => 368,\n    'args' => \n    array (\n      0 => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'get_calendar_appointments\',\\n    \'class\' => \'Calendar\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\index.php\',\\n    \'line\' => 368,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Calendar.php',
    'line' => 806,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'You do not have the required permissions for this task.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Calendar.php',
         'line' => 652,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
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
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 368,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'get_calendar_appointments',
    'class' => 'Calendar',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-05-06 03:24:35 --> JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'get_calendar_appointments',\n    'class' => 'Calendar',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\index.php',\n    'line' => 368,\n    'args' => \n    array (\n      0 => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'get_calendar_appointments\',\\n    \'class\' => \'Calendar\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\index.php\',\\n    \'line\' => 368,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Calendar.php',
    'line' => 806,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'You do not have the required permissions for this task.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Calendar.php',
         'line' => 652,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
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
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 368,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'get_calendar_appointments',
    'class' => 'Calendar',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-05-06 03:25:35 --> JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'get_calendar_appointments',\n    'class' => 'Calendar',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\index.php',\n    'line' => 368,\n    'args' => \n    array (\n      0 => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'get_calendar_appointments\',\\n    \'class\' => \'Calendar\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\index.php\',\\n    \'line\' => 368,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Calendar.php',
    'line' => 806,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'You do not have the required permissions for this task.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Calendar.php',
         'line' => 652,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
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
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 368,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'get_calendar_appointments',
    'class' => 'Calendar',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-05-06 03:26:35 --> JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\n  0 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    'line' => 481,\n    'function' => 'get_calendar_appointments',\n    'class' => 'Calendar',\n    'type' => '->',\n    'args' => \n    array (\n    ),\n  ),\n  1 => \n  array (\n    'file' => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\index.php',\n    'line' => 372,\n    'args' => \n    array (\n      0 => 'C:\\\\xampp\\\\htdocs\\\\easyappointments-1.5.2\\\\system\\\\core\\\\CodeIgniter.php',\n    ),\n    'function' => 'require_once',\n  ),\n)"} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\http_helper.php',
    'line' => 142,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'JSON exception: {"success":false,"message":"You do not have the required permissions for this task.","trace":"array (\\n  0 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    \'line\' => 481,\\n    \'function\' => \'get_calendar_appointments\',\\n    \'class\' => \'Calendar\',\\n    \'type\' => \'->\',\\n    \'args\' => \\n    array (\\n    ),\\n  ),\\n  1 => \\n  array (\\n    \'file\' => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\index.php\',\\n    \'line\' => 372,\\n    \'args\' => \\n    array (\\n      0 => \'C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\easyappointments-1.5.2\\\\\\\\system\\\\\\\\core\\\\\\\\CodeIgniter.php\',\\n    ),\\n    \'function\' => \'require_once\',\\n  ),\\n)"}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Calendar.php',
    'line' => 806,
    'function' => 'json_exception',
    'args' => 
    array (
      0 => 
      \RuntimeException::__set_state(array(
         'message' => 'You do not have the required permissions for this task.',
         'string' => '',
         'code' => 0,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Calendar.php',
         'line' => 652,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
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
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 372,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
    'line' => 481,
    'function' => 'get_calendar_appointments',
    'class' => 'Calendar',
    'type' => '->',
    'args' => 
    array (
    ),
  ),
)
ERROR - 2026-05-06 03:28:07 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Lang.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\language_helper.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-05-06 03:29:24 --> Notifications - Could not email appointment-saved to provider (9) : Could not instantiate mail function. Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 352,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Notifications - Could not email appointment-saved to provider (9) : Could not instantiate mail function.',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 129,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 03:29:22 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI
Content-Type: multipart/alternative;
 boundary="b2=_ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI"

--b2=_ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 11:00 am                
            
            
                
                    Final                
                
                    06/05/2026 11:30 am
                
            
            
                
                    Zona horaria                
                
                    Mexico_City (-6:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    Lucas Vergara                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/jxczZVYS2ARC        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 11:00 am                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 11:30 am
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Mexico_City (-6:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    Lucas Vergara                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/jxczZVYS2ARC" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/jxczZVYS2ARC        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI--

--b1=_ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLTQ1YzQ4Y2NlMmUyZDdmYmRlYTFhZmM1MWM3YzZhZDI2DQpEVFNUQVJUOjIw
MjYwNTA2VDE3MDAwMFoNCkRURU5EOjIwMjYwNTA2VDE3MzAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogTHVjYXMgVmVyZ2FyYVxuRGly
ZWNjacOzbg0KICBkZSBFLW1haWw6IFxuTsO6bWVybyBkZSB0ZWzDqWZvbm86IFxuRG9taWNpbGlv
OiBcbkNpdWRhZDogXG5Dw7NkaWdvIHANCiBvc3RhbDogXG5cbk5vdGFzXG5cbg0KTE9DQVRJT046
U2FsYSBTdXBlcmlvcg0KRFRTVEFNUDoyMDI2MDUwNlQwMTI5MjJaDQpBVFRFTkRFRTtDVVRZUEU9
SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVEUy1BQ1RJT047DQog
UlNWUD1UUlVFO0NOPUx1Y2FzIFZlcmdhcmE6DQpBVFRFTkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtS
T0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1BQ0NFUFRFRDtSU1ZQDQogPUZBTFNFO0NOPUpv
ZWwgTXXDsW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KT1JHQU5JWkVSO0NOPUpvZWwgTXXD
sW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KQkVHSU46VkFMQVJNDQpUUklHR0VSO1ZBTFVF
PURBVEUtVElNRToyMDI2MDUwNlQxNjQ1MDBaDQpBQ1RJT046RU1BSUwNClNVTU1BUlk6QWxhcm0g
bm90aWZpY2F0aW9uDQpERVNDUklQVElPTjpUaGlzIGlzIGFuIGV2ZW50IHJlbWluZGVyDQpBVFRF
TkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVE
Uy1BQ1RJT047DQogUlNWUD1UUlVFO0NOPUx1Y2FzIFZlcmdhcmE6DQpFTkQ6VkFMQVJNDQpCRUdJ
TjpWQUxBUk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE2MDAwMFoNCkFDVElP
TjpFTUFJTA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMg
YW4gZXZlbnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBB
UlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049THVjYXMgVmVy
Z2FyYToNCkVORDpWQUxBUk0NCkVORDpWRVZFTlQNCkVORDpWQ0FMRU5EQVINCg==

--b1=_ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 115,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 9,
                'create_datetime' => '2026-05-06 03:29:22',
                'update_datetime' => '2026-05-06 03:29:22',
                'book_datetime' => '2026-05-06 03:29:22',
                'start_datetime' => '2026-05-06 11:00:00',
                'end_datetime' => '2026-05-06 11:30:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'jxczZVYS2ARC',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 13,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 13,
                'create_datetime' => '2026-05-06 03:29:22',
                'update_datetime' => '2026-05-06 03:29:22',
                'first_name' => 'Lucas',
                'last_name' => 'Vergara',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'lucas vergara',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/jxczZVYS2ARC',
              8 => 'kakta@live.com.mx',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-45c48cce2e2d7fbdea1afc51c7c6ad26
DTSTART:20260506T170000Z
DTEND:20260506T173000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: Lucas Vergara\\nDirección
  de E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo p
 ostal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260506T012922Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lucas Vergara:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T164500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lucas Vergara:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T160000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lucas Vergara:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'America/Mexico_City',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 9,
                'create_datetime' => '2026-05-06 03:29:22',
                'update_datetime' => '2026-05-06 03:29:22',
                'book_datetime' => '2026-05-06 03:29:22',
                'start_datetime' => '2026-05-06 11:00:00',
                'end_datetime' => '2026-05-06 11:30:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'jxczZVYS2ARC',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 13,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 13,
                'create_datetime' => '2026-05-06 03:29:22',
                'update_datetime' => '2026-05-06 03:29:22',
                'first_name' => 'Lucas',
                'last_name' => 'Vergara',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'lucas vergara',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 372,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to provider',
      2 => 9,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 9,
        'create_datetime' => '2026-05-06 03:29:22',
        'update_datetime' => '2026-05-06 03:29:22',
        'book_datetime' => '2026-05-06 03:29:22',
        'start_datetime' => '2026-05-06 11:00:00',
        'end_datetime' => '2026-05-06 11:30:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => 'jxczZVYS2ARC',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 13,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 13,
        'create_datetime' => '2026-05-06 03:29:22',
        'update_datetime' => '2026-05-06 03:29:22',
        'first_name' => 'Lucas',
        'last_name' => 'Vergara',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'lucas vergara',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 03:29:24 --> #0 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1689): PHPMailer\PHPMailer\PHPMailer->mailSend('Date: Wed, 6 Ma...', '--b1=_ugUe3JGCY...')
#1 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#2 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#3 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Notifications.php(115): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, 'Se ha agendado ...', 'Haga clic en la...', 'http://localhos...', 'kakta@live.com....', 'BEGIN:VCALENDAR...', 'America/Mexico_...')
#4 C:\xampp\htdocs\easyappointments-1.5.2\application\controllers\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\xampp\htdocs\easyappointments-1.5.2\system\core\CodeIgniter.php(481): Booking->register()
#6 C:\xampp\htdocs\easyappointments-1.5.2\index.php(372): require_once('C:\\xampp\\htdocs...')
#7 {main} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 356,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '#0 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1689): PHPMailer\\PHPMailer\\PHPMailer->mailSend(\'Date: Wed, 6 Ma...\', \'--b1=_ugUe3JGCY...\')
#1 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1521): PHPMailer\\PHPMailer\\PHPMailer->postSend()
#2 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php(119): PHPMailer\\PHPMailer\\PHPMailer->send()
#3 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php(115): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, \'Se ha agendado ...\', \'Haga clic en la...\', \'http://localhos...\', \'kakta@live.com....\', \'BEGIN:VCALENDAR...\', \'America/Mexico_...\')
#4 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php(481): Booking->register()
#6 C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php(372): require_once(\'C:\\\\xampp\\\\htdocs...\')
#7 {main}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 129,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 03:29:22 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI
Content-Type: multipart/alternative;
 boundary="b2=_ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI"

--b2=_ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 11:00 am                
            
            
                
                    Final                
                
                    06/05/2026 11:30 am
                
            
            
                
                    Zona horaria                
                
                    Mexico_City (-6:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    Lucas Vergara                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/jxczZVYS2ARC        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 11:00 am                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 11:30 am
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Mexico_City (-6:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    Lucas Vergara                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/jxczZVYS2ARC" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/jxczZVYS2ARC        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI--

--b1=_ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLTQ1YzQ4Y2NlMmUyZDdmYmRlYTFhZmM1MWM3YzZhZDI2DQpEVFNUQVJUOjIw
MjYwNTA2VDE3MDAwMFoNCkRURU5EOjIwMjYwNTA2VDE3MzAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogTHVjYXMgVmVyZ2FyYVxuRGly
ZWNjacOzbg0KICBkZSBFLW1haWw6IFxuTsO6bWVybyBkZSB0ZWzDqWZvbm86IFxuRG9taWNpbGlv
OiBcbkNpdWRhZDogXG5Dw7NkaWdvIHANCiBvc3RhbDogXG5cbk5vdGFzXG5cbg0KTE9DQVRJT046
U2FsYSBTdXBlcmlvcg0KRFRTVEFNUDoyMDI2MDUwNlQwMTI5MjJaDQpBVFRFTkRFRTtDVVRZUEU9
SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVEUy1BQ1RJT047DQog
UlNWUD1UUlVFO0NOPUx1Y2FzIFZlcmdhcmE6DQpBVFRFTkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtS
T0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1BQ0NFUFRFRDtSU1ZQDQogPUZBTFNFO0NOPUpv
ZWwgTXXDsW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KT1JHQU5JWkVSO0NOPUpvZWwgTXXD
sW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KQkVHSU46VkFMQVJNDQpUUklHR0VSO1ZBTFVF
PURBVEUtVElNRToyMDI2MDUwNlQxNjQ1MDBaDQpBQ1RJT046RU1BSUwNClNVTU1BUlk6QWxhcm0g
bm90aWZpY2F0aW9uDQpERVNDUklQVElPTjpUaGlzIGlzIGFuIGV2ZW50IHJlbWluZGVyDQpBVFRF
TkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVE
Uy1BQ1RJT047DQogUlNWUD1UUlVFO0NOPUx1Y2FzIFZlcmdhcmE6DQpFTkQ6VkFMQVJNDQpCRUdJ
TjpWQUxBUk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE2MDAwMFoNCkFDVElP
TjpFTUFJTA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMg
YW4gZXZlbnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBB
UlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049THVjYXMgVmVy
Z2FyYToNCkVORDpWQUxBUk0NCkVORDpWRVZFTlQNCkVORDpWQ0FMRU5EQVINCg==

--b1=_ugUe3JGCYS4jFxJmtEohJlTp9LGBkhm3Cg2OtuHTI--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 115,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 9,
                'create_datetime' => '2026-05-06 03:29:22',
                'update_datetime' => '2026-05-06 03:29:22',
                'book_datetime' => '2026-05-06 03:29:22',
                'start_datetime' => '2026-05-06 11:00:00',
                'end_datetime' => '2026-05-06 11:30:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'jxczZVYS2ARC',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 13,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 13,
                'create_datetime' => '2026-05-06 03:29:22',
                'update_datetime' => '2026-05-06 03:29:22',
                'first_name' => 'Lucas',
                'last_name' => 'Vergara',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'lucas vergara',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/jxczZVYS2ARC',
              8 => 'kakta@live.com.mx',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-45c48cce2e2d7fbdea1afc51c7c6ad26
DTSTART:20260506T170000Z
DTEND:20260506T173000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: Lucas Vergara\\nDirección
  de E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo p
 ostal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260506T012922Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lucas Vergara:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T164500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lucas Vergara:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T160000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lucas Vergara:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'America/Mexico_City',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 9,
                'create_datetime' => '2026-05-06 03:29:22',
                'update_datetime' => '2026-05-06 03:29:22',
                'book_datetime' => '2026-05-06 03:29:22',
                'start_datetime' => '2026-05-06 11:00:00',
                'end_datetime' => '2026-05-06 11:30:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'jxczZVYS2ARC',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 13,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 13,
                'create_datetime' => '2026-05-06 03:29:22',
                'update_datetime' => '2026-05-06 03:29:22',
                'first_name' => 'Lucas',
                'last_name' => 'Vergara',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'lucas vergara',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 372,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to provider',
      2 => 9,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 9,
        'create_datetime' => '2026-05-06 03:29:22',
        'update_datetime' => '2026-05-06 03:29:22',
        'book_datetime' => '2026-05-06 03:29:22',
        'start_datetime' => '2026-05-06 11:00:00',
        'end_datetime' => '2026-05-06 11:30:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => 'jxczZVYS2ARC',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 13,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 13,
        'create_datetime' => '2026-05-06 03:29:22',
        'update_datetime' => '2026-05-06 03:29:22',
        'first_name' => 'Lucas',
        'last_name' => 'Vergara',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'lucas vergara',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 03:29:27 --> Notifications - Could not email appointment-saved to admin (9) : Could not instantiate mail function. Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 352,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Notifications - Could not email appointment-saved to admin (9) : Could not instantiate mail function.',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 161,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 03:29:24 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI
Content-Type: multipart/alternative;
 boundary="b2=_xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI"

--b2=_xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 7:00 pm                
            
            
                
                    Final                
                
                    06/05/2026 7:30 pm
                
            
            
                
                    Zona horaria                
                
                    Berlin (+1:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    Lucas Vergara                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/jxczZVYS2ARC        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 7:00 pm                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 7:30 pm
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Berlin (+1:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    Lucas Vergara                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/jxczZVYS2ARC" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/jxczZVYS2ARC        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI--

--b1=_xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLTQ1YzQ4Y2NlMmUyZDdmYmRlYTFhZmM1MWM3YzZhZDI2DQpEVFNUQVJUOjIw
MjYwNTA2VDE3MDAwMFoNCkRURU5EOjIwMjYwNTA2VDE3MzAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogTHVjYXMgVmVyZ2FyYVxuRGly
ZWNjacOzbg0KICBkZSBFLW1haWw6IFxuTsO6bWVybyBkZSB0ZWzDqWZvbm86IFxuRG9taWNpbGlv
OiBcbkNpdWRhZDogXG5Dw7NkaWdvIHANCiBvc3RhbDogXG5cbk5vdGFzXG5cbg0KTE9DQVRJT046
U2FsYSBTdXBlcmlvcg0KRFRTVEFNUDoyMDI2MDUwNlQwMTI5MjJaDQpBVFRFTkRFRTtDVVRZUEU9
SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVEUy1BQ1RJT047DQog
UlNWUD1UUlVFO0NOPUx1Y2FzIFZlcmdhcmE6DQpBVFRFTkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtS
T0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1BQ0NFUFRFRDtSU1ZQDQogPUZBTFNFO0NOPUpv
ZWwgTXXDsW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KT1JHQU5JWkVSO0NOPUpvZWwgTXXD
sW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KQkVHSU46VkFMQVJNDQpUUklHR0VSO1ZBTFVF
PURBVEUtVElNRToyMDI2MDUwNlQxNjQ1MDBaDQpBQ1RJT046RU1BSUwNClNVTU1BUlk6QWxhcm0g
bm90aWZpY2F0aW9uDQpERVNDUklQVElPTjpUaGlzIGlzIGFuIGV2ZW50IHJlbWluZGVyDQpBVFRF
TkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVE
Uy1BQ1RJT047DQogUlNWUD1UUlVFO0NOPUx1Y2FzIFZlcmdhcmE6DQpFTkQ6VkFMQVJNDQpCRUdJ
TjpWQUxBUk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE2MDAwMFoNCkFDVElP
TjpFTUFJTA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMg
YW4gZXZlbnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBB
UlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049THVjYXMgVmVy
Z2FyYToNCkVORDpWQUxBUk0NCkVORDpWRVZFTlQNCkVORDpWQ0FMRU5EQVINCg==

--b1=_xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 147,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 9,
                'create_datetime' => '2026-05-06 03:29:22',
                'update_datetime' => '2026-05-06 03:29:22',
                'book_datetime' => '2026-05-06 03:29:22',
                'start_datetime' => '2026-05-06 19:00:00',
                'end_datetime' => '2026-05-06 19:30:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'jxczZVYS2ARC',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 13,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 13,
                'create_datetime' => '2026-05-06 03:29:22',
                'update_datetime' => '2026-05-06 03:29:22',
                'first_name' => 'Lucas',
                'last_name' => 'Vergara',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'lucas vergara',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/jxczZVYS2ARC',
              8 => 'petermarmuz@gmail.com',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-45c48cce2e2d7fbdea1afc51c7c6ad26
DTSTART:20260506T170000Z
DTEND:20260506T173000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: Lucas Vergara\\nDirección
  de E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo p
 ostal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260506T012922Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lucas Vergara:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T164500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lucas Vergara:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T160000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lucas Vergara:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'Europe/Berlin',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 9,
                'create_datetime' => '2026-05-06 03:29:22',
                'update_datetime' => '2026-05-06 03:29:22',
                'book_datetime' => '2026-05-06 03:29:22',
                'start_datetime' => '2026-05-06 11:00:00',
                'end_datetime' => '2026-05-06 11:30:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'jxczZVYS2ARC',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 13,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 13,
                'create_datetime' => '2026-05-06 03:29:22',
                'update_datetime' => '2026-05-06 03:29:22',
                'first_name' => 'Lucas',
                'last_name' => 'Vergara',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'lucas vergara',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 372,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to admin',
      2 => 9,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 9,
        'create_datetime' => '2026-05-06 03:29:22',
        'update_datetime' => '2026-05-06 03:29:22',
        'book_datetime' => '2026-05-06 03:29:22',
        'start_datetime' => '2026-05-06 11:00:00',
        'end_datetime' => '2026-05-06 11:30:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => 'jxczZVYS2ARC',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 13,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 13,
        'create_datetime' => '2026-05-06 03:29:22',
        'update_datetime' => '2026-05-06 03:29:22',
        'first_name' => 'Lucas',
        'last_name' => 'Vergara',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'lucas vergara',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 03:29:27 --> #0 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1689): PHPMailer\PHPMailer\PHPMailer->mailSend('Date: Wed, 6 Ma...', '--b1=_xiLJFyrKl...')
#1 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#2 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#3 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Notifications.php(147): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, 'Se ha agendado ...', 'Haga clic en la...', 'http://localhos...', 'petermarmuz@gma...', 'BEGIN:VCALENDAR...', 'Europe/Berlin')
#4 C:\xampp\htdocs\easyappointments-1.5.2\application\controllers\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\xampp\htdocs\easyappointments-1.5.2\system\core\CodeIgniter.php(481): Booking->register()
#6 C:\xampp\htdocs\easyappointments-1.5.2\index.php(372): require_once('C:\\xampp\\htdocs...')
#7 {main} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 356,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '#0 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1689): PHPMailer\\PHPMailer\\PHPMailer->mailSend(\'Date: Wed, 6 Ma...\', \'--b1=_xiLJFyrKl...\')
#1 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1521): PHPMailer\\PHPMailer\\PHPMailer->postSend()
#2 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php(119): PHPMailer\\PHPMailer\\PHPMailer->send()
#3 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php(147): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, \'Se ha agendado ...\', \'Haga clic en la...\', \'http://localhos...\', \'petermarmuz@gma...\', \'BEGIN:VCALENDAR...\', \'Europe/Berlin\')
#4 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php(481): Booking->register()
#6 C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php(372): require_once(\'C:\\\\xampp\\\\htdocs...\')
#7 {main}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 161,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 03:29:24 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI
Content-Type: multipart/alternative;
 boundary="b2=_xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI"

--b2=_xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 7:00 pm                
            
            
                
                    Final                
                
                    06/05/2026 7:30 pm
                
            
            
                
                    Zona horaria                
                
                    Berlin (+1:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    Lucas Vergara                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/jxczZVYS2ARC        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 7:00 pm                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 7:30 pm
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Berlin (+1:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    Lucas Vergara                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/jxczZVYS2ARC" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/jxczZVYS2ARC        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI--

--b1=_xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLTQ1YzQ4Y2NlMmUyZDdmYmRlYTFhZmM1MWM3YzZhZDI2DQpEVFNUQVJUOjIw
MjYwNTA2VDE3MDAwMFoNCkRURU5EOjIwMjYwNTA2VDE3MzAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogTHVjYXMgVmVyZ2FyYVxuRGly
ZWNjacOzbg0KICBkZSBFLW1haWw6IFxuTsO6bWVybyBkZSB0ZWzDqWZvbm86IFxuRG9taWNpbGlv
OiBcbkNpdWRhZDogXG5Dw7NkaWdvIHANCiBvc3RhbDogXG5cbk5vdGFzXG5cbg0KTE9DQVRJT046
U2FsYSBTdXBlcmlvcg0KRFRTVEFNUDoyMDI2MDUwNlQwMTI5MjJaDQpBVFRFTkRFRTtDVVRZUEU9
SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVEUy1BQ1RJT047DQog
UlNWUD1UUlVFO0NOPUx1Y2FzIFZlcmdhcmE6DQpBVFRFTkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtS
T0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1BQ0NFUFRFRDtSU1ZQDQogPUZBTFNFO0NOPUpv
ZWwgTXXDsW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KT1JHQU5JWkVSO0NOPUpvZWwgTXXD
sW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KQkVHSU46VkFMQVJNDQpUUklHR0VSO1ZBTFVF
PURBVEUtVElNRToyMDI2MDUwNlQxNjQ1MDBaDQpBQ1RJT046RU1BSUwNClNVTU1BUlk6QWxhcm0g
bm90aWZpY2F0aW9uDQpERVNDUklQVElPTjpUaGlzIGlzIGFuIGV2ZW50IHJlbWluZGVyDQpBVFRF
TkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVE
Uy1BQ1RJT047DQogUlNWUD1UUlVFO0NOPUx1Y2FzIFZlcmdhcmE6DQpFTkQ6VkFMQVJNDQpCRUdJ
TjpWQUxBUk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE2MDAwMFoNCkFDVElP
TjpFTUFJTA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMg
YW4gZXZlbnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBB
UlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049THVjYXMgVmVy
Z2FyYToNCkVORDpWQUxBUk0NCkVORDpWRVZFTlQNCkVORDpWQ0FMRU5EQVINCg==

--b1=_xiLJFyrKlNig6VZ6Rnelkaf7QHC7kwJbcNP0KyedahI--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 147,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 9,
                'create_datetime' => '2026-05-06 03:29:22',
                'update_datetime' => '2026-05-06 03:29:22',
                'book_datetime' => '2026-05-06 03:29:22',
                'start_datetime' => '2026-05-06 19:00:00',
                'end_datetime' => '2026-05-06 19:30:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'jxczZVYS2ARC',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 13,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 13,
                'create_datetime' => '2026-05-06 03:29:22',
                'update_datetime' => '2026-05-06 03:29:22',
                'first_name' => 'Lucas',
                'last_name' => 'Vergara',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'lucas vergara',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/jxczZVYS2ARC',
              8 => 'petermarmuz@gmail.com',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-45c48cce2e2d7fbdea1afc51c7c6ad26
DTSTART:20260506T170000Z
DTEND:20260506T173000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: Lucas Vergara\\nDirección
  de E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo p
 ostal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260506T012922Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lucas Vergara:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T164500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lucas Vergara:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T160000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lucas Vergara:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'Europe/Berlin',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 9,
                'create_datetime' => '2026-05-06 03:29:22',
                'update_datetime' => '2026-05-06 03:29:22',
                'book_datetime' => '2026-05-06 03:29:22',
                'start_datetime' => '2026-05-06 11:00:00',
                'end_datetime' => '2026-05-06 11:30:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'jxczZVYS2ARC',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 13,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 13,
                'create_datetime' => '2026-05-06 03:29:22',
                'update_datetime' => '2026-05-06 03:29:22',
                'first_name' => 'Lucas',
                'last_name' => 'Vergara',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'lucas vergara',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 372,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to admin',
      2 => 9,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 9,
        'create_datetime' => '2026-05-06 03:29:22',
        'update_datetime' => '2026-05-06 03:29:22',
        'book_datetime' => '2026-05-06 03:29:22',
        'start_datetime' => '2026-05-06 11:00:00',
        'end_datetime' => '2026-05-06 11:30:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => 'jxczZVYS2ARC',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 13,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 13,
        'create_datetime' => '2026-05-06 03:29:22',
        'update_datetime' => '2026-05-06 03:29:22',
        'first_name' => 'Lucas',
        'last_name' => 'Vergara',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'lucas vergara',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 03:30:48 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Lang.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\language_helper.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-05-06 03:32:38 --> Notifications - Could not email appointment-saved to provider (10) : Could not instantiate mail function. Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 352,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Notifications - Could not email appointment-saved to provider (10) : Could not instantiate mail function.',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 129,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 03:32:36 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g
Content-Type: multipart/alternative;
 boundary="b2=_y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g"

--b2=_y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 11:00 am                
            
            
                
                    Final                
                
                    06/05/2026 11:30 am
                
            
            
                
                    Zona horaria                
                
                    Mexico_City (-6:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    Lili Tellez                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/skCbeyf9hlRS        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 11:00 am                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 11:30 am
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Mexico_City (-6:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    Lili Tellez                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/skCbeyf9hlRS" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/skCbeyf9hlRS        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g--

--b1=_y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLWQzZDk0NDY4MDJhNDQyNTk3NTVkMzhlNmQxNjNlODIwDQpEVFNUQVJUOjIw
MjYwNTA2VDE3MDAwMFoNCkRURU5EOjIwMjYwNTA2VDE3MzAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogTGlsaSBUZWxsZXpcbkRpcmVj
Y2nDs24gZA0KIGUgRS1tYWlsOiBcbk7Dum1lcm8gZGUgdGVsw6lmb25vOiBcbkRvbWljaWxpbzog
XG5DaXVkYWQ6IFxuQ8OzZGlnbyBwb3MNCiB0YWw6IFxuXG5Ob3Rhc1xuXG4NCkxPQ0FUSU9OOlNh
bGEgU3VwZXJpb3INCkRUU1RBTVA6MjAyNjA1MDZUMDEzMjM1Wg0KQVRURU5ERUU7Q1VUWVBFPUlO
RElWSURVQUw7Uk9MRT1SRVEtUEFSVElDSVBBTlQ7UEFSVFNUQVQ9TkVFRFMtQUNUSU9OOw0KIFJT
VlA9VFJVRTtDTj1MaWxpIFRlbGxlejoNCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9
UkVRLVBBUlRJQ0lQQU5UO1BBUlRTVEFUPUFDQ0VQVEVEO1JTVlANCiA9RkFMU0U7Q049Sm9lbCBN
dcOxb3o6bWFpbHRvOmtha3RhQGxpdmUuY29tLm14DQpPUkdBTklaRVI7Q049Sm9lbCBNdcOxb3o6
bWFpbHRvOmtha3RhQGxpdmUuY29tLm14DQpCRUdJTjpWQUxBUk0NClRSSUdHRVI7VkFMVUU9REFU
RS1USU1FOjIwMjYwNTA2VDE2NDUwMFoNCkFDVElPTjpFTUFJTA0KU1VNTUFSWTpBbGFybSBub3Rp
ZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMgYW4gZXZlbnQgcmVtaW5kZXINCkFUVEVOREVF
O0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBBUlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFD
VElPTjsNCiBSU1ZQPVRSVUU7Q049TGlsaSBUZWxsZXo6DQpFTkQ6VkFMQVJNDQpCRUdJTjpWQUxB
Uk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE2MDAwMFoNCkFDVElPTjpFTUFJ
TA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMgYW4gZXZl
bnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBBUlRJQ0lQ
QU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049TGlsaSBUZWxsZXo6DQpF
TkQ6VkFMQVJNDQpFTkQ6VkVWRU5UDQpFTkQ6VkNBTEVOREFSDQo=

--b1=_y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 115,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 10,
                'create_datetime' => '2026-05-06 03:32:35',
                'update_datetime' => '2026-05-06 03:32:35',
                'book_datetime' => '2026-05-06 03:32:35',
                'start_datetime' => '2026-05-06 11:00:00',
                'end_datetime' => '2026-05-06 11:30:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'skCbeyf9hlRS',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 14,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 14,
                'create_datetime' => '2026-05-06 03:32:35',
                'update_datetime' => '2026-05-06 03:32:35',
                'first_name' => 'Lili',
                'last_name' => 'Tellez',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'lili tellez',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/skCbeyf9hlRS',
              8 => 'kakta@live.com.mx',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-d3d9446802a44259755d38e6d163e820
DTSTART:20260506T170000Z
DTEND:20260506T173000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: Lili Tellez\\nDirección d
 e E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo pos
 tal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260506T013235Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lili Tellez:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T164500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lili Tellez:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T160000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lili Tellez:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'America/Mexico_City',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 10,
                'create_datetime' => '2026-05-06 03:32:35',
                'update_datetime' => '2026-05-06 03:32:35',
                'book_datetime' => '2026-05-06 03:32:35',
                'start_datetime' => '2026-05-06 11:00:00',
                'end_datetime' => '2026-05-06 11:30:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'skCbeyf9hlRS',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 14,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 14,
                'create_datetime' => '2026-05-06 03:32:35',
                'update_datetime' => '2026-05-06 03:32:35',
                'first_name' => 'Lili',
                'last_name' => 'Tellez',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'lili tellez',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 372,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to provider',
      2 => 10,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 10,
        'create_datetime' => '2026-05-06 03:32:35',
        'update_datetime' => '2026-05-06 03:32:35',
        'book_datetime' => '2026-05-06 03:32:35',
        'start_datetime' => '2026-05-06 11:00:00',
        'end_datetime' => '2026-05-06 11:30:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => 'skCbeyf9hlRS',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 14,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 14,
        'create_datetime' => '2026-05-06 03:32:35',
        'update_datetime' => '2026-05-06 03:32:35',
        'first_name' => 'Lili',
        'last_name' => 'Tellez',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'lili tellez',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 03:32:38 --> #0 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1689): PHPMailer\PHPMailer\PHPMailer->mailSend('Date: Wed, 6 Ma...', '--b1=_y4Exve37D...')
#1 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#2 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#3 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Notifications.php(115): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, 'Se ha agendado ...', 'Haga clic en la...', 'http://localhos...', 'kakta@live.com....', 'BEGIN:VCALENDAR...', 'America/Mexico_...')
#4 C:\xampp\htdocs\easyappointments-1.5.2\application\controllers\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\xampp\htdocs\easyappointments-1.5.2\system\core\CodeIgniter.php(481): Booking->register()
#6 C:\xampp\htdocs\easyappointments-1.5.2\index.php(372): require_once('C:\\xampp\\htdocs...')
#7 {main} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 356,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '#0 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1689): PHPMailer\\PHPMailer\\PHPMailer->mailSend(\'Date: Wed, 6 Ma...\', \'--b1=_y4Exve37D...\')
#1 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1521): PHPMailer\\PHPMailer\\PHPMailer->postSend()
#2 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php(119): PHPMailer\\PHPMailer\\PHPMailer->send()
#3 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php(115): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, \'Se ha agendado ...\', \'Haga clic en la...\', \'http://localhos...\', \'kakta@live.com....\', \'BEGIN:VCALENDAR...\', \'America/Mexico_...\')
#4 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php(481): Booking->register()
#6 C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php(372): require_once(\'C:\\\\xampp\\\\htdocs...\')
#7 {main}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 129,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 03:32:36 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g
Content-Type: multipart/alternative;
 boundary="b2=_y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g"

--b2=_y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 11:00 am                
            
            
                
                    Final                
                
                    06/05/2026 11:30 am
                
            
            
                
                    Zona horaria                
                
                    Mexico_City (-6:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    Lili Tellez                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/skCbeyf9hlRS        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 11:00 am                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 11:30 am
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Mexico_City (-6:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    Lili Tellez                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/skCbeyf9hlRS" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/skCbeyf9hlRS        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g--

--b1=_y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLWQzZDk0NDY4MDJhNDQyNTk3NTVkMzhlNmQxNjNlODIwDQpEVFNUQVJUOjIw
MjYwNTA2VDE3MDAwMFoNCkRURU5EOjIwMjYwNTA2VDE3MzAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogTGlsaSBUZWxsZXpcbkRpcmVj
Y2nDs24gZA0KIGUgRS1tYWlsOiBcbk7Dum1lcm8gZGUgdGVsw6lmb25vOiBcbkRvbWljaWxpbzog
XG5DaXVkYWQ6IFxuQ8OzZGlnbyBwb3MNCiB0YWw6IFxuXG5Ob3Rhc1xuXG4NCkxPQ0FUSU9OOlNh
bGEgU3VwZXJpb3INCkRUU1RBTVA6MjAyNjA1MDZUMDEzMjM1Wg0KQVRURU5ERUU7Q1VUWVBFPUlO
RElWSURVQUw7Uk9MRT1SRVEtUEFSVElDSVBBTlQ7UEFSVFNUQVQ9TkVFRFMtQUNUSU9OOw0KIFJT
VlA9VFJVRTtDTj1MaWxpIFRlbGxlejoNCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9
UkVRLVBBUlRJQ0lQQU5UO1BBUlRTVEFUPUFDQ0VQVEVEO1JTVlANCiA9RkFMU0U7Q049Sm9lbCBN
dcOxb3o6bWFpbHRvOmtha3RhQGxpdmUuY29tLm14DQpPUkdBTklaRVI7Q049Sm9lbCBNdcOxb3o6
bWFpbHRvOmtha3RhQGxpdmUuY29tLm14DQpCRUdJTjpWQUxBUk0NClRSSUdHRVI7VkFMVUU9REFU
RS1USU1FOjIwMjYwNTA2VDE2NDUwMFoNCkFDVElPTjpFTUFJTA0KU1VNTUFSWTpBbGFybSBub3Rp
ZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMgYW4gZXZlbnQgcmVtaW5kZXINCkFUVEVOREVF
O0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBBUlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFD
VElPTjsNCiBSU1ZQPVRSVUU7Q049TGlsaSBUZWxsZXo6DQpFTkQ6VkFMQVJNDQpCRUdJTjpWQUxB
Uk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE2MDAwMFoNCkFDVElPTjpFTUFJ
TA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMgYW4gZXZl
bnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBBUlRJQ0lQ
QU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049TGlsaSBUZWxsZXo6DQpF
TkQ6VkFMQVJNDQpFTkQ6VkVWRU5UDQpFTkQ6VkNBTEVOREFSDQo=

--b1=_y4Exve37Dekhq2ysCiyzmvJTBHK9izxYXxfag4g--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 115,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 10,
                'create_datetime' => '2026-05-06 03:32:35',
                'update_datetime' => '2026-05-06 03:32:35',
                'book_datetime' => '2026-05-06 03:32:35',
                'start_datetime' => '2026-05-06 11:00:00',
                'end_datetime' => '2026-05-06 11:30:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'skCbeyf9hlRS',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 14,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 14,
                'create_datetime' => '2026-05-06 03:32:35',
                'update_datetime' => '2026-05-06 03:32:35',
                'first_name' => 'Lili',
                'last_name' => 'Tellez',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'lili tellez',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/skCbeyf9hlRS',
              8 => 'kakta@live.com.mx',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-d3d9446802a44259755d38e6d163e820
DTSTART:20260506T170000Z
DTEND:20260506T173000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: Lili Tellez\\nDirección d
 e E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo pos
 tal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260506T013235Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lili Tellez:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T164500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lili Tellez:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T160000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lili Tellez:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'America/Mexico_City',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 10,
                'create_datetime' => '2026-05-06 03:32:35',
                'update_datetime' => '2026-05-06 03:32:35',
                'book_datetime' => '2026-05-06 03:32:35',
                'start_datetime' => '2026-05-06 11:00:00',
                'end_datetime' => '2026-05-06 11:30:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'skCbeyf9hlRS',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 14,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 14,
                'create_datetime' => '2026-05-06 03:32:35',
                'update_datetime' => '2026-05-06 03:32:35',
                'first_name' => 'Lili',
                'last_name' => 'Tellez',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'lili tellez',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 372,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to provider',
      2 => 10,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 10,
        'create_datetime' => '2026-05-06 03:32:35',
        'update_datetime' => '2026-05-06 03:32:35',
        'book_datetime' => '2026-05-06 03:32:35',
        'start_datetime' => '2026-05-06 11:00:00',
        'end_datetime' => '2026-05-06 11:30:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => 'skCbeyf9hlRS',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 14,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 14,
        'create_datetime' => '2026-05-06 03:32:35',
        'update_datetime' => '2026-05-06 03:32:35',
        'first_name' => 'Lili',
        'last_name' => 'Tellez',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'lili tellez',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 03:32:40 --> Notifications - Could not email appointment-saved to admin (10) : Could not instantiate mail function. Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 352,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Notifications - Could not email appointment-saved to admin (10) : Could not instantiate mail function.',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 161,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 03:32:38 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0
Content-Type: multipart/alternative;
 boundary="b2=_fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0"

--b2=_fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 7:00 pm                
            
            
                
                    Final                
                
                    06/05/2026 7:30 pm
                
            
            
                
                    Zona horaria                
                
                    Berlin (+1:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    Lili Tellez                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/skCbeyf9hlRS        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 7:00 pm                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 7:30 pm
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Berlin (+1:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    Lili Tellez                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/skCbeyf9hlRS" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/skCbeyf9hlRS        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0--

--b1=_fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLWQzZDk0NDY4MDJhNDQyNTk3NTVkMzhlNmQxNjNlODIwDQpEVFNUQVJUOjIw
MjYwNTA2VDE3MDAwMFoNCkRURU5EOjIwMjYwNTA2VDE3MzAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogTGlsaSBUZWxsZXpcbkRpcmVj
Y2nDs24gZA0KIGUgRS1tYWlsOiBcbk7Dum1lcm8gZGUgdGVsw6lmb25vOiBcbkRvbWljaWxpbzog
XG5DaXVkYWQ6IFxuQ8OzZGlnbyBwb3MNCiB0YWw6IFxuXG5Ob3Rhc1xuXG4NCkxPQ0FUSU9OOlNh
bGEgU3VwZXJpb3INCkRUU1RBTVA6MjAyNjA1MDZUMDEzMjM1Wg0KQVRURU5ERUU7Q1VUWVBFPUlO
RElWSURVQUw7Uk9MRT1SRVEtUEFSVElDSVBBTlQ7UEFSVFNUQVQ9TkVFRFMtQUNUSU9OOw0KIFJT
VlA9VFJVRTtDTj1MaWxpIFRlbGxlejoNCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9
UkVRLVBBUlRJQ0lQQU5UO1BBUlRTVEFUPUFDQ0VQVEVEO1JTVlANCiA9RkFMU0U7Q049Sm9lbCBN
dcOxb3o6bWFpbHRvOmtha3RhQGxpdmUuY29tLm14DQpPUkdBTklaRVI7Q049Sm9lbCBNdcOxb3o6
bWFpbHRvOmtha3RhQGxpdmUuY29tLm14DQpCRUdJTjpWQUxBUk0NClRSSUdHRVI7VkFMVUU9REFU
RS1USU1FOjIwMjYwNTA2VDE2NDUwMFoNCkFDVElPTjpFTUFJTA0KU1VNTUFSWTpBbGFybSBub3Rp
ZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMgYW4gZXZlbnQgcmVtaW5kZXINCkFUVEVOREVF
O0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBBUlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFD
VElPTjsNCiBSU1ZQPVRSVUU7Q049TGlsaSBUZWxsZXo6DQpFTkQ6VkFMQVJNDQpCRUdJTjpWQUxB
Uk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE2MDAwMFoNCkFDVElPTjpFTUFJ
TA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMgYW4gZXZl
bnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBBUlRJQ0lQ
QU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049TGlsaSBUZWxsZXo6DQpF
TkQ6VkFMQVJNDQpFTkQ6VkVWRU5UDQpFTkQ6VkNBTEVOREFSDQo=

--b1=_fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 147,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 10,
                'create_datetime' => '2026-05-06 03:32:35',
                'update_datetime' => '2026-05-06 03:32:35',
                'book_datetime' => '2026-05-06 03:32:35',
                'start_datetime' => '2026-05-06 19:00:00',
                'end_datetime' => '2026-05-06 19:30:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'skCbeyf9hlRS',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 14,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 14,
                'create_datetime' => '2026-05-06 03:32:35',
                'update_datetime' => '2026-05-06 03:32:35',
                'first_name' => 'Lili',
                'last_name' => 'Tellez',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'lili tellez',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/skCbeyf9hlRS',
              8 => 'petermarmuz@gmail.com',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-d3d9446802a44259755d38e6d163e820
DTSTART:20260506T170000Z
DTEND:20260506T173000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: Lili Tellez\\nDirección d
 e E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo pos
 tal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260506T013235Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lili Tellez:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T164500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lili Tellez:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T160000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lili Tellez:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'Europe/Berlin',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 10,
                'create_datetime' => '2026-05-06 03:32:35',
                'update_datetime' => '2026-05-06 03:32:35',
                'book_datetime' => '2026-05-06 03:32:35',
                'start_datetime' => '2026-05-06 11:00:00',
                'end_datetime' => '2026-05-06 11:30:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'skCbeyf9hlRS',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 14,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 14,
                'create_datetime' => '2026-05-06 03:32:35',
                'update_datetime' => '2026-05-06 03:32:35',
                'first_name' => 'Lili',
                'last_name' => 'Tellez',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'lili tellez',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 372,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to admin',
      2 => 10,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 10,
        'create_datetime' => '2026-05-06 03:32:35',
        'update_datetime' => '2026-05-06 03:32:35',
        'book_datetime' => '2026-05-06 03:32:35',
        'start_datetime' => '2026-05-06 11:00:00',
        'end_datetime' => '2026-05-06 11:30:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => 'skCbeyf9hlRS',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 14,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 14,
        'create_datetime' => '2026-05-06 03:32:35',
        'update_datetime' => '2026-05-06 03:32:35',
        'first_name' => 'Lili',
        'last_name' => 'Tellez',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'lili tellez',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 03:32:40 --> #0 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1689): PHPMailer\PHPMailer\PHPMailer->mailSend('Date: Wed, 6 Ma...', '--b1=_fcjL8D9FC...')
#1 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#2 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#3 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Notifications.php(147): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, 'Se ha agendado ...', 'Haga clic en la...', 'http://localhos...', 'petermarmuz@gma...', 'BEGIN:VCALENDAR...', 'Europe/Berlin')
#4 C:\xampp\htdocs\easyappointments-1.5.2\application\controllers\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\xampp\htdocs\easyappointments-1.5.2\system\core\CodeIgniter.php(481): Booking->register()
#6 C:\xampp\htdocs\easyappointments-1.5.2\index.php(372): require_once('C:\\xampp\\htdocs...')
#7 {main} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 356,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '#0 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1689): PHPMailer\\PHPMailer\\PHPMailer->mailSend(\'Date: Wed, 6 Ma...\', \'--b1=_fcjL8D9FC...\')
#1 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1521): PHPMailer\\PHPMailer\\PHPMailer->postSend()
#2 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php(119): PHPMailer\\PHPMailer\\PHPMailer->send()
#3 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php(147): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, \'Se ha agendado ...\', \'Haga clic en la...\', \'http://localhos...\', \'petermarmuz@gma...\', \'BEGIN:VCALENDAR...\', \'Europe/Berlin\')
#4 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php(481): Booking->register()
#6 C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php(372): require_once(\'C:\\\\xampp\\\\htdocs...\')
#7 {main}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 161,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 03:32:38 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0
Content-Type: multipart/alternative;
 boundary="b2=_fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0"

--b2=_fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 7:00 pm                
            
            
                
                    Final                
                
                    06/05/2026 7:30 pm
                
            
            
                
                    Zona horaria                
                
                    Berlin (+1:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    Lili Tellez                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/skCbeyf9hlRS        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 7:00 pm                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 7:30 pm
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Berlin (+1:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    Lili Tellez                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/skCbeyf9hlRS" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/skCbeyf9hlRS        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0--

--b1=_fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLWQzZDk0NDY4MDJhNDQyNTk3NTVkMzhlNmQxNjNlODIwDQpEVFNUQVJUOjIw
MjYwNTA2VDE3MDAwMFoNCkRURU5EOjIwMjYwNTA2VDE3MzAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogTGlsaSBUZWxsZXpcbkRpcmVj
Y2nDs24gZA0KIGUgRS1tYWlsOiBcbk7Dum1lcm8gZGUgdGVsw6lmb25vOiBcbkRvbWljaWxpbzog
XG5DaXVkYWQ6IFxuQ8OzZGlnbyBwb3MNCiB0YWw6IFxuXG5Ob3Rhc1xuXG4NCkxPQ0FUSU9OOlNh
bGEgU3VwZXJpb3INCkRUU1RBTVA6MjAyNjA1MDZUMDEzMjM1Wg0KQVRURU5ERUU7Q1VUWVBFPUlO
RElWSURVQUw7Uk9MRT1SRVEtUEFSVElDSVBBTlQ7UEFSVFNUQVQ9TkVFRFMtQUNUSU9OOw0KIFJT
VlA9VFJVRTtDTj1MaWxpIFRlbGxlejoNCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9
UkVRLVBBUlRJQ0lQQU5UO1BBUlRTVEFUPUFDQ0VQVEVEO1JTVlANCiA9RkFMU0U7Q049Sm9lbCBN
dcOxb3o6bWFpbHRvOmtha3RhQGxpdmUuY29tLm14DQpPUkdBTklaRVI7Q049Sm9lbCBNdcOxb3o6
bWFpbHRvOmtha3RhQGxpdmUuY29tLm14DQpCRUdJTjpWQUxBUk0NClRSSUdHRVI7VkFMVUU9REFU
RS1USU1FOjIwMjYwNTA2VDE2NDUwMFoNCkFDVElPTjpFTUFJTA0KU1VNTUFSWTpBbGFybSBub3Rp
ZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMgYW4gZXZlbnQgcmVtaW5kZXINCkFUVEVOREVF
O0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBBUlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFD
VElPTjsNCiBSU1ZQPVRSVUU7Q049TGlsaSBUZWxsZXo6DQpFTkQ6VkFMQVJNDQpCRUdJTjpWQUxB
Uk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE2MDAwMFoNCkFDVElPTjpFTUFJ
TA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMgYW4gZXZl
bnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBBUlRJQ0lQ
QU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049TGlsaSBUZWxsZXo6DQpF
TkQ6VkFMQVJNDQpFTkQ6VkVWRU5UDQpFTkQ6VkNBTEVOREFSDQo=

--b1=_fcjL8D9FCKgXJEOnRY6jo5zyEZzfMIeZ22Z6jjDnS0--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 147,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 10,
                'create_datetime' => '2026-05-06 03:32:35',
                'update_datetime' => '2026-05-06 03:32:35',
                'book_datetime' => '2026-05-06 03:32:35',
                'start_datetime' => '2026-05-06 19:00:00',
                'end_datetime' => '2026-05-06 19:30:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'skCbeyf9hlRS',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 14,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 14,
                'create_datetime' => '2026-05-06 03:32:35',
                'update_datetime' => '2026-05-06 03:32:35',
                'first_name' => 'Lili',
                'last_name' => 'Tellez',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'lili tellez',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/skCbeyf9hlRS',
              8 => 'petermarmuz@gmail.com',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-d3d9446802a44259755d38e6d163e820
DTSTART:20260506T170000Z
DTEND:20260506T173000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: Lili Tellez\\nDirección d
 e E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo pos
 tal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260506T013235Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lili Tellez:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T164500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lili Tellez:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T160000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Lili Tellez:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'Europe/Berlin',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 10,
                'create_datetime' => '2026-05-06 03:32:35',
                'update_datetime' => '2026-05-06 03:32:35',
                'book_datetime' => '2026-05-06 03:32:35',
                'start_datetime' => '2026-05-06 11:00:00',
                'end_datetime' => '2026-05-06 11:30:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => 'skCbeyf9hlRS',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 14,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 14,
                'create_datetime' => '2026-05-06 03:32:35',
                'update_datetime' => '2026-05-06 03:32:35',
                'first_name' => 'Lili',
                'last_name' => 'Tellez',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'lili tellez',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 372,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to admin',
      2 => 10,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 10,
        'create_datetime' => '2026-05-06 03:32:35',
        'update_datetime' => '2026-05-06 03:32:35',
        'book_datetime' => '2026-05-06 03:32:35',
        'start_datetime' => '2026-05-06 11:00:00',
        'end_datetime' => '2026-05-06 11:30:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => 'skCbeyf9hlRS',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 14,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 14,
        'create_datetime' => '2026-05-06 03:32:35',
        'update_datetime' => '2026-05-06 03:32:35',
        'first_name' => 'Lili',
        'last_name' => 'Tellez',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'lili tellez',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 06:23:58 --> Could not find the language line "trigger_sync_hint" Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\Lang.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\helpers\\language_helper.php',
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
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\views\\pages\\calendar.php',
    'line' => 31,
    'function' => 'lang',
    'args' => 
    array (
      0 => 'trigger_sync_hint',
    ),
  ),
)
ERROR - 2026-05-06 06:25:49 --> Notifications - Could not email appointment-saved to provider (11) : Could not instantiate mail function. Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 352,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Notifications - Could not email appointment-saved to provider (11) : Could not instantiate mail function.',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 129,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 06:25:46 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo
Content-Type: multipart/alternative;
 boundary="b2=_oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo"

--b2=_oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 11:30 am                
            
            
                
                    Final                
                
                    06/05/2026 12:00 pm
                
            
            
                
                    Zona horaria                
                
                    Mexico_City (-6:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    Sergio Medina                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/5Yg9kI1dUWBw        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 11:30 am                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 12:00 pm
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Mexico_City (-6:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    Sergio Medina                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/5Yg9kI1dUWBw" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/5Yg9kI1dUWBw        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo--

--b1=_oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLTY1MTJiZDQzZDljYWE2ZTAyYzk5MGIwYTgyNjUyZGNhDQpEVFNUQVJUOjIw
MjYwNTA2VDE3MzAwMFoNCkRURU5EOjIwMjYwNTA2VDE4MDAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogU2VyZ2lvIE1lZGluYVxuRGly
ZWNjacOzbg0KICBkZSBFLW1haWw6IFxuTsO6bWVybyBkZSB0ZWzDqWZvbm86IFxuRG9taWNpbGlv
OiBcbkNpdWRhZDogXG5Dw7NkaWdvIHANCiBvc3RhbDogXG5cbk5vdGFzXG5cbg0KTE9DQVRJT046
U2FsYSBTdXBlcmlvcg0KRFRTVEFNUDoyMDI2MDUwNlQwNDI1NDZaDQpBVFRFTkRFRTtDVVRZUEU9
SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVEUy1BQ1RJT047DQog
UlNWUD1UUlVFO0NOPVNlcmdpbyBNZWRpbmE6DQpBVFRFTkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtS
T0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1BQ0NFUFRFRDtSU1ZQDQogPUZBTFNFO0NOPUpv
ZWwgTXXDsW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KT1JHQU5JWkVSO0NOPUpvZWwgTXXD
sW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KQkVHSU46VkFMQVJNDQpUUklHR0VSO1ZBTFVF
PURBVEUtVElNRToyMDI2MDUwNlQxNzE1MDBaDQpBQ1RJT046RU1BSUwNClNVTU1BUlk6QWxhcm0g
bm90aWZpY2F0aW9uDQpERVNDUklQVElPTjpUaGlzIGlzIGFuIGV2ZW50IHJlbWluZGVyDQpBVFRF
TkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVE
Uy1BQ1RJT047DQogUlNWUD1UUlVFO0NOPVNlcmdpbyBNZWRpbmE6DQpFTkQ6VkFMQVJNDQpCRUdJ
TjpWQUxBUk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE2MzAwMFoNCkFDVElP
TjpFTUFJTA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMg
YW4gZXZlbnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBB
UlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049U2VyZ2lvIE1l
ZGluYToNCkVORDpWQUxBUk0NCkVORDpWRVZFTlQNCkVORDpWQ0FMRU5EQVINCg==

--b1=_oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 115,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 11,
                'create_datetime' => '2026-05-06 06:25:46',
                'update_datetime' => '2026-05-06 06:25:46',
                'book_datetime' => '2026-05-06 06:25:46',
                'start_datetime' => '2026-05-06 11:30:00',
                'end_datetime' => '2026-05-06 12:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => '5Yg9kI1dUWBw',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 15,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 15,
                'create_datetime' => '2026-05-06 06:25:46',
                'update_datetime' => '2026-05-06 06:25:46',
                'first_name' => 'Sergio',
                'last_name' => 'Medina',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'sergio medina',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/5Yg9kI1dUWBw',
              8 => 'kakta@live.com.mx',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-6512bd43d9caa6e02c990b0a82652dca
DTSTART:20260506T173000Z
DTEND:20260506T180000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: Sergio Medina\\nDirección
  de E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo p
 ostal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260506T042546Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Sergio Medina:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T171500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Sergio Medina:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T163000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Sergio Medina:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'America/Mexico_City',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 11,
                'create_datetime' => '2026-05-06 06:25:46',
                'update_datetime' => '2026-05-06 06:25:46',
                'book_datetime' => '2026-05-06 06:25:46',
                'start_datetime' => '2026-05-06 11:30:00',
                'end_datetime' => '2026-05-06 12:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => '5Yg9kI1dUWBw',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 15,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 15,
                'create_datetime' => '2026-05-06 06:25:46',
                'update_datetime' => '2026-05-06 06:25:46',
                'first_name' => 'Sergio',
                'last_name' => 'Medina',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'sergio medina',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 372,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to provider',
      2 => 11,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 11,
        'create_datetime' => '2026-05-06 06:25:46',
        'update_datetime' => '2026-05-06 06:25:46',
        'book_datetime' => '2026-05-06 06:25:46',
        'start_datetime' => '2026-05-06 11:30:00',
        'end_datetime' => '2026-05-06 12:00:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => '5Yg9kI1dUWBw',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 15,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 15,
        'create_datetime' => '2026-05-06 06:25:46',
        'update_datetime' => '2026-05-06 06:25:46',
        'first_name' => 'Sergio',
        'last_name' => 'Medina',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'sergio medina',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 06:25:49 --> #0 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1689): PHPMailer\PHPMailer\PHPMailer->mailSend('Date: Wed, 6 Ma...', '--b1=_oOhlQEIEB...')
#1 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#2 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#3 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Notifications.php(115): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, 'Se ha agendado ...', 'Haga clic en la...', 'http://localhos...', 'kakta@live.com....', 'BEGIN:VCALENDAR...', 'America/Mexico_...')
#4 C:\xampp\htdocs\easyappointments-1.5.2\application\controllers\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\xampp\htdocs\easyappointments-1.5.2\system\core\CodeIgniter.php(481): Booking->register()
#6 C:\xampp\htdocs\easyappointments-1.5.2\index.php(372): require_once('C:\\xampp\\htdocs...')
#7 {main} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 356,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '#0 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1689): PHPMailer\\PHPMailer\\PHPMailer->mailSend(\'Date: Wed, 6 Ma...\', \'--b1=_oOhlQEIEB...\')
#1 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1521): PHPMailer\\PHPMailer\\PHPMailer->postSend()
#2 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php(119): PHPMailer\\PHPMailer\\PHPMailer->send()
#3 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php(115): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, \'Se ha agendado ...\', \'Haga clic en la...\', \'http://localhos...\', \'kakta@live.com....\', \'BEGIN:VCALENDAR...\', \'America/Mexico_...\')
#4 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php(481): Booking->register()
#6 C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php(372): require_once(\'C:\\\\xampp\\\\htdocs...\')
#7 {main}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 129,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 06:25:46 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo
Content-Type: multipart/alternative;
 boundary="b2=_oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo"

--b2=_oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 11:30 am                
            
            
                
                    Final                
                
                    06/05/2026 12:00 pm
                
            
            
                
                    Zona horaria                
                
                    Mexico_City (-6:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    Sergio Medina                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/5Yg9kI1dUWBw        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 11:30 am                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 12:00 pm
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Mexico_City (-6:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    Sergio Medina                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/5Yg9kI1dUWBw" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/5Yg9kI1dUWBw        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo--

--b1=_oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLTY1MTJiZDQzZDljYWE2ZTAyYzk5MGIwYTgyNjUyZGNhDQpEVFNUQVJUOjIw
MjYwNTA2VDE3MzAwMFoNCkRURU5EOjIwMjYwNTA2VDE4MDAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogU2VyZ2lvIE1lZGluYVxuRGly
ZWNjacOzbg0KICBkZSBFLW1haWw6IFxuTsO6bWVybyBkZSB0ZWzDqWZvbm86IFxuRG9taWNpbGlv
OiBcbkNpdWRhZDogXG5Dw7NkaWdvIHANCiBvc3RhbDogXG5cbk5vdGFzXG5cbg0KTE9DQVRJT046
U2FsYSBTdXBlcmlvcg0KRFRTVEFNUDoyMDI2MDUwNlQwNDI1NDZaDQpBVFRFTkRFRTtDVVRZUEU9
SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVEUy1BQ1RJT047DQog
UlNWUD1UUlVFO0NOPVNlcmdpbyBNZWRpbmE6DQpBVFRFTkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtS
T0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1BQ0NFUFRFRDtSU1ZQDQogPUZBTFNFO0NOPUpv
ZWwgTXXDsW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KT1JHQU5JWkVSO0NOPUpvZWwgTXXD
sW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KQkVHSU46VkFMQVJNDQpUUklHR0VSO1ZBTFVF
PURBVEUtVElNRToyMDI2MDUwNlQxNzE1MDBaDQpBQ1RJT046RU1BSUwNClNVTU1BUlk6QWxhcm0g
bm90aWZpY2F0aW9uDQpERVNDUklQVElPTjpUaGlzIGlzIGFuIGV2ZW50IHJlbWluZGVyDQpBVFRF
TkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVE
Uy1BQ1RJT047DQogUlNWUD1UUlVFO0NOPVNlcmdpbyBNZWRpbmE6DQpFTkQ6VkFMQVJNDQpCRUdJ
TjpWQUxBUk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE2MzAwMFoNCkFDVElP
TjpFTUFJTA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMg
YW4gZXZlbnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBB
UlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049U2VyZ2lvIE1l
ZGluYToNCkVORDpWQUxBUk0NCkVORDpWRVZFTlQNCkVORDpWQ0FMRU5EQVINCg==

--b1=_oOhlQEIEBTJLtcdIZ89UXB75DNEsRhon66c1xSrqEo--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 115,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 11,
                'create_datetime' => '2026-05-06 06:25:46',
                'update_datetime' => '2026-05-06 06:25:46',
                'book_datetime' => '2026-05-06 06:25:46',
                'start_datetime' => '2026-05-06 11:30:00',
                'end_datetime' => '2026-05-06 12:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => '5Yg9kI1dUWBw',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 15,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 15,
                'create_datetime' => '2026-05-06 06:25:46',
                'update_datetime' => '2026-05-06 06:25:46',
                'first_name' => 'Sergio',
                'last_name' => 'Medina',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'sergio medina',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/5Yg9kI1dUWBw',
              8 => 'kakta@live.com.mx',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-6512bd43d9caa6e02c990b0a82652dca
DTSTART:20260506T173000Z
DTEND:20260506T180000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: Sergio Medina\\nDirección
  de E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo p
 ostal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260506T042546Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Sergio Medina:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T171500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Sergio Medina:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T163000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Sergio Medina:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'America/Mexico_City',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 11,
                'create_datetime' => '2026-05-06 06:25:46',
                'update_datetime' => '2026-05-06 06:25:46',
                'book_datetime' => '2026-05-06 06:25:46',
                'start_datetime' => '2026-05-06 11:30:00',
                'end_datetime' => '2026-05-06 12:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => '5Yg9kI1dUWBw',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 15,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 15,
                'create_datetime' => '2026-05-06 06:25:46',
                'update_datetime' => '2026-05-06 06:25:46',
                'first_name' => 'Sergio',
                'last_name' => 'Medina',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'sergio medina',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 372,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to provider',
      2 => 11,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 11,
        'create_datetime' => '2026-05-06 06:25:46',
        'update_datetime' => '2026-05-06 06:25:46',
        'book_datetime' => '2026-05-06 06:25:46',
        'start_datetime' => '2026-05-06 11:30:00',
        'end_datetime' => '2026-05-06 12:00:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => '5Yg9kI1dUWBw',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 15,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 15,
        'create_datetime' => '2026-05-06 06:25:46',
        'update_datetime' => '2026-05-06 06:25:46',
        'first_name' => 'Sergio',
        'last_name' => 'Medina',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'sergio medina',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 06:25:51 --> Notifications - Could not email appointment-saved to admin (11) : Could not instantiate mail function. Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 352,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => 'Notifications - Could not email appointment-saved to admin (11) : Could not instantiate mail function.',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 161,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 06:25:49 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8
Content-Type: multipart/alternative;
 boundary="b2=_0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8"

--b2=_0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 7:30 pm                
            
            
                
                    Final                
                
                    06/05/2026 8:00 pm
                
            
            
                
                    Zona horaria                
                
                    Berlin (+1:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    Sergio Medina                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/5Yg9kI1dUWBw        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 7:30 pm                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 8:00 pm
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Berlin (+1:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    Sergio Medina                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/5Yg9kI1dUWBw" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/5Yg9kI1dUWBw        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8--

--b1=_0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLTY1MTJiZDQzZDljYWE2ZTAyYzk5MGIwYTgyNjUyZGNhDQpEVFNUQVJUOjIw
MjYwNTA2VDE3MzAwMFoNCkRURU5EOjIwMjYwNTA2VDE4MDAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogU2VyZ2lvIE1lZGluYVxuRGly
ZWNjacOzbg0KICBkZSBFLW1haWw6IFxuTsO6bWVybyBkZSB0ZWzDqWZvbm86IFxuRG9taWNpbGlv
OiBcbkNpdWRhZDogXG5Dw7NkaWdvIHANCiBvc3RhbDogXG5cbk5vdGFzXG5cbg0KTE9DQVRJT046
U2FsYSBTdXBlcmlvcg0KRFRTVEFNUDoyMDI2MDUwNlQwNDI1NDZaDQpBVFRFTkRFRTtDVVRZUEU9
SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVEUy1BQ1RJT047DQog
UlNWUD1UUlVFO0NOPVNlcmdpbyBNZWRpbmE6DQpBVFRFTkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtS
T0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1BQ0NFUFRFRDtSU1ZQDQogPUZBTFNFO0NOPUpv
ZWwgTXXDsW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KT1JHQU5JWkVSO0NOPUpvZWwgTXXD
sW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KQkVHSU46VkFMQVJNDQpUUklHR0VSO1ZBTFVF
PURBVEUtVElNRToyMDI2MDUwNlQxNzE1MDBaDQpBQ1RJT046RU1BSUwNClNVTU1BUlk6QWxhcm0g
bm90aWZpY2F0aW9uDQpERVNDUklQVElPTjpUaGlzIGlzIGFuIGV2ZW50IHJlbWluZGVyDQpBVFRF
TkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVE
Uy1BQ1RJT047DQogUlNWUD1UUlVFO0NOPVNlcmdpbyBNZWRpbmE6DQpFTkQ6VkFMQVJNDQpCRUdJ
TjpWQUxBUk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE2MzAwMFoNCkFDVElP
TjpFTUFJTA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMg
YW4gZXZlbnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBB
UlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049U2VyZ2lvIE1l
ZGluYToNCkVORDpWQUxBUk0NCkVORDpWRVZFTlQNCkVORDpWQ0FMRU5EQVINCg==

--b1=_0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 147,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 11,
                'create_datetime' => '2026-05-06 06:25:46',
                'update_datetime' => '2026-05-06 06:25:46',
                'book_datetime' => '2026-05-06 06:25:46',
                'start_datetime' => '2026-05-06 19:30:00',
                'end_datetime' => '2026-05-06 20:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => '5Yg9kI1dUWBw',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 15,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 15,
                'create_datetime' => '2026-05-06 06:25:46',
                'update_datetime' => '2026-05-06 06:25:46',
                'first_name' => 'Sergio',
                'last_name' => 'Medina',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'sergio medina',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/5Yg9kI1dUWBw',
              8 => 'petermarmuz@gmail.com',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-6512bd43d9caa6e02c990b0a82652dca
DTSTART:20260506T173000Z
DTEND:20260506T180000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: Sergio Medina\\nDirección
  de E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo p
 ostal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260506T042546Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Sergio Medina:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T171500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Sergio Medina:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T163000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Sergio Medina:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'Europe/Berlin',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 11,
                'create_datetime' => '2026-05-06 06:25:46',
                'update_datetime' => '2026-05-06 06:25:46',
                'book_datetime' => '2026-05-06 06:25:46',
                'start_datetime' => '2026-05-06 11:30:00',
                'end_datetime' => '2026-05-06 12:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => '5Yg9kI1dUWBw',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 15,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 15,
                'create_datetime' => '2026-05-06 06:25:46',
                'update_datetime' => '2026-05-06 06:25:46',
                'first_name' => 'Sergio',
                'last_name' => 'Medina',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'sergio medina',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 372,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to admin',
      2 => 11,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 11,
        'create_datetime' => '2026-05-06 06:25:46',
        'update_datetime' => '2026-05-06 06:25:46',
        'book_datetime' => '2026-05-06 06:25:46',
        'start_datetime' => '2026-05-06 11:30:00',
        'end_datetime' => '2026-05-06 12:00:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => '5Yg9kI1dUWBw',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 15,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 15,
        'create_datetime' => '2026-05-06 06:25:46',
        'update_datetime' => '2026-05-06 06:25:46',
        'first_name' => 'Sergio',
        'last_name' => 'Medina',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'sergio medina',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
ERROR - 2026-05-06 06:25:51 --> #0 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1689): PHPMailer\PHPMailer\PHPMailer->mailSend('Date: Wed, 6 Ma...', '--b1=_0Ydbjw0q5...')
#1 C:\xampp\htdocs\easyappointments-1.5.2\vendor\phpmailer\phpmailer\src\PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#2 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#3 C:\xampp\htdocs\easyappointments-1.5.2\application\libraries\Notifications.php(147): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, 'Se ha agendado ...', 'Haga clic en la...', 'http://localhos...', 'petermarmuz@gma...', 'BEGIN:VCALENDAR...', 'Europe/Berlin')
#4 C:\xampp\htdocs\easyappointments-1.5.2\application\controllers\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\xampp\htdocs\easyappointments-1.5.2\system\core\CodeIgniter.php(481): Booking->register()
#6 C:\xampp\htdocs\easyappointments-1.5.2\index.php(372): require_once('C:\\xampp\\htdocs...')
#7 {main} Trace: array (
  0 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 356,
    'function' => 'log_message',
    'args' => 
    array (
      0 => 'error',
      1 => '#0 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1689): PHPMailer\\PHPMailer\\PHPMailer->mailSend(\'Date: Wed, 6 Ma...\', \'--b1=_0Ydbjw0q5...\')
#1 C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php(1521): PHPMailer\\PHPMailer\\PHPMailer->postSend()
#2 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php(119): PHPMailer\\PHPMailer\\PHPMailer->send()
#3 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php(147): Email_messages->send_appointment_saved(Array, Array, Array, Array, Array, \'Se ha agendado ...\', \'Haga clic en la...\', \'http://localhos...\', \'petermarmuz@gma...\', \'BEGIN:VCALENDAR...\', \'Europe/Berlin\')
#4 C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php(465): Notifications->notify_appointment_saved(Array, Array, Array, Array, Array, false)
#5 C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php(481): Booking->register()
#6 C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php(372): require_once(\'C:\\\\xampp\\\\htdocs...\')
#7 {main}',
    ),
  ),
  1 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
    'line' => 161,
    'function' => 'log_exception',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      \PHPMailer\PHPMailer\Exception::__set_state(array(
         'message' => 'Could not instantiate mail function.',
         'string' => '',
         'code' => 2,
         'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
         'line' => 1973,
         'trace' => 
        array (
          0 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1689,
            'function' => 'mailSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
              0 => 'Date: Wed, 6 May 2026 06:25:49 +0200
From: Be Fit <contacto@asysbit.com>
Reply-To: contacto@asysbit.com
Message-ID: <0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8@localhost>
X-Mailer: PHPMailer 6.9.3 (https://github.com/PHPMailer/PHPMailer)
MIME-Version: 1.0
Content-Type: multipart/mixed;
 boundary="b1=_0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8"
Content-Transfer-Encoding: 8bit

',
              1 => '--b1=_0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8
Content-Type: multipart/alternative;
 boundary="b2=_0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8"

--b2=_0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8
Content-Type: text/plain; charset=UTF-8
Content-Transfer-Encoding: 8bit


    
        Detalles de la cita | Easy!Appointments
    
    
        
            Be Fit        
        
        
            Se ha agendado una nueva cita en su calendario.                
            Haga clic en la cita para realizar cambios.                
            Detalles de la cita                
            
                
                    Servicio                
                
                    CrossFit                
            
            
                
                    Proveedor                
                
                    Joel Muñoz                
            
            
                
                    Inicio                
                
                    06/05/2026 7:30 pm                
            
            
                
                    Final                
                
                    06/05/2026 8:00 pm
                
            
            
                
                    Zona horaria                
                
                    Berlin (+1:00)                
                                        
                    
                        Estado                    
                    
                        Booked                    
                
            
            
                
                    Descripción                
                
                    Clase de CrossFit                
                                        
                    
                        Ubicación                    
                    
                        Sala Superior                    
                
            
                            
            Detalles del cliente                
            
                
                    Nombre                
                
                    Sergio Medina                
            
            
                
                    Dirección de E-mail                
                
                                    
            
            
                
                    Número de teléfono                
                
                                    
            
            
                
                    Domicilio                
                
                                    
            
                
            Enlace a la cita                
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/5Yg9kI1dUWBw        
        
        Powered by
        
            Easy!Appointments
        
        |
        
            Be Fit        
    

--b2=_0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8
Content-Type: text/html; charset=UTF-8
Content-Transfer-Encoding: 8bit


<html lang="en">
<head>
    <title>
        Detalles de la cita | Easy!Appointments
    </title>
</head>
<body style="font: 13px arial, helvetica, tahoma;">

<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div id="header"
         style="background-color: #ffa200; height: 45px; padding: 10px 15px;">
        <strong id="logo" style="color: white; font-size: 20px; margin-top: 10px; display: inline-block">
            Be Fit        </strong>
    </div>

    <div id="content" style="padding: 10px 15px; min-height: 400px;">
        <h2>
            Se ha agendado una nueva cita en su calendario.        </h2>

        <p>
            Haga clic en la cita para realizar cambios.        </p>

        <h2>
            Detalles de la cita        </h2>

        <table id="appointment-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Servicio                </td>
                <td style="padding: 3px;">
                    CrossFit                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Proveedor                </td>
                <td style="padding: 3px;">
                    Joel Muñoz                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Inicio                </td>
                <td style="padding: 3px;">
                    06/05/2026 7:30 pm                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Final                </td>
                <td style="padding: 3px;">
                    06/05/2026 8:00 pm
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Zona horaria                </td>
                <td style="padding: 3px;">
                    Berlin (+1:00)                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Estado                    </td>
                    <td style="padding: 3px;">
                        Booked                    </td>
                </tr>
            
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Descripción                </td>
                <td style="padding: 3px;">
                    Clase de CrossFit                </td>
            </tr>

                            <tr>
                    <td class="label" style="padding: 3px;font-weight: bold;">
                        Ubicación                    </td>
                    <td style="padding: 3px;">
                        Sala Superior                    </td>
                </tr>
            
                    </table>

        <h2>
            Detalles del cliente        </h2>

        <table id="customer-details">
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Nombre                </td>
                <td style="padding: 3px;">
                    Sergio Medina                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Dirección de E-mail                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Número de teléfono                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
            <tr>
                <td class="label" style="padding: 3px;font-weight: bold;">
                    Domicilio                </td>
                <td style="padding: 3px;">
                                    </td>
            </tr>
        </table>

        <h2>
            Enlace a la cita        </h2>

        <a href="http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/5Yg9kI1dUWBw" style="width: 600px;">
            http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/5Yg9kI1dUWBw        </a>
    </div>

    <div id="footer" style="padding: 10px; text-align: center; margin-top: 10px;
                border-top: 1px solid #EEE; background: #FAFAFA;">
        Powered by
        <a href="https://easyappointments.org" style="text-decoration: none;">
            Easy!Appointments
        </a>
        |
        <a href="https://www.instagram.com/be_fit_brisas/" style="text-decoration: none;">
            Be Fit        </a>
    </div>
</div>

</body>
</html>


--b2=_0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8--

--b1=_0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8
Content-Type: text/calendar; name=invitation.ics
Content-Transfer-Encoding: base64
Content-Disposition: attachment; filename=invitation.ics

QkVHSU46VkNBTEVOREFSDQpWRVJTSU9OOjIuMA0KUFJPRElEOi0vL0Vhc3lBcHBvaW50bWVudHMv
L09wZW4gU291cmNlIFdlYiBTY2hlZHVsZXIvL0VODQpDQUxTQ0FMRTpHUkVHT1JJQU4NCk1FVEhP
RDpQVUJMSVNIDQpCRUdJTjpWVElNRVpPTkUNClRaSUQ6QW1lcmljYS9NZXhpY29fQ2l0eQ0KQkVH
SU46U1RBTkRBUkQNCkRUU1RBUlQ6MjAyNTEyMzFUMjMwMDAwWg0KVFpPRkZTRVRUTzotMDYwMA0K
VFpPRkZTRVRGUk9NOi0wNjAwDQpFTkQ6U1RBTkRBUkQNCkVORDpWVElNRVpPTkUNCkJFR0lOOlZF
VkVOVA0KVUlEOmVhLTY1MTJiZDQzZDljYWE2ZTAyYzk5MGIwYTgyNjUyZGNhDQpEVFNUQVJUOjIw
MjYwNTA2VDE3MzAwMFoNCkRURU5EOjIwMjYwNTA2VDE4MDAwMFoNClNUQVRVUzpDT05GSVJNRUQN
ClNVTU1BUlk6Q3Jvc3NGaXQNCkRFU0NSSVBUSU9OOlxuUHJvdmVlZG9yXG5cbk5vbWJyZTogSm9l
bCBNdcOxb3pcbkRpcmVjY2nDs24gZGUgRS1tYWlsOiANCiBrYWt0YUBsaXZlLmNvbS5teFxuTsO6
bWVybyBkZSB0ZWzDqWZvbm86IDQ3NzU1ODU1NDVcbkRvbWljaWxpbzogXG5DaXVkDQogYWQ6IFxu
Q8OzZGlnbyBwb3N0YWw6IFxuXG5DbGllbnRlXG5cbk5vbWJyZTogU2VyZ2lvIE1lZGluYVxuRGly
ZWNjacOzbg0KICBkZSBFLW1haWw6IFxuTsO6bWVybyBkZSB0ZWzDqWZvbm86IFxuRG9taWNpbGlv
OiBcbkNpdWRhZDogXG5Dw7NkaWdvIHANCiBvc3RhbDogXG5cbk5vdGFzXG5cbg0KTE9DQVRJT046
U2FsYSBTdXBlcmlvcg0KRFRTVEFNUDoyMDI2MDUwNlQwNDI1NDZaDQpBVFRFTkRFRTtDVVRZUEU9
SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVEUy1BQ1RJT047DQog
UlNWUD1UUlVFO0NOPVNlcmdpbyBNZWRpbmE6DQpBVFRFTkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtS
T0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1BQ0NFUFRFRDtSU1ZQDQogPUZBTFNFO0NOPUpv
ZWwgTXXDsW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KT1JHQU5JWkVSO0NOPUpvZWwgTXXD
sW96Om1haWx0bzprYWt0YUBsaXZlLmNvbS5teA0KQkVHSU46VkFMQVJNDQpUUklHR0VSO1ZBTFVF
PURBVEUtVElNRToyMDI2MDUwNlQxNzE1MDBaDQpBQ1RJT046RU1BSUwNClNVTU1BUlk6QWxhcm0g
bm90aWZpY2F0aW9uDQpERVNDUklQVElPTjpUaGlzIGlzIGFuIGV2ZW50IHJlbWluZGVyDQpBVFRF
TkRFRTtDVVRZUEU9SU5ESVZJRFVBTDtST0xFPVJFUS1QQVJUSUNJUEFOVDtQQVJUU1RBVD1ORUVE
Uy1BQ1RJT047DQogUlNWUD1UUlVFO0NOPVNlcmdpbyBNZWRpbmE6DQpFTkQ6VkFMQVJNDQpCRUdJ
TjpWQUxBUk0NClRSSUdHRVI7VkFMVUU9REFURS1USU1FOjIwMjYwNTA2VDE2MzAwMFoNCkFDVElP
TjpFTUFJTA0KU1VNTUFSWTpBbGFybSBub3RpZmljYXRpb24NCkRFU0NSSVBUSU9OOlRoaXMgaXMg
YW4gZXZlbnQgcmVtaW5kZXINCkFUVEVOREVFO0NVVFlQRT1JTkRJVklEVUFMO1JPTEU9UkVRLVBB
UlRJQ0lQQU5UO1BBUlRTVEFUPU5FRURTLUFDVElPTjsNCiBSU1ZQPVRSVUU7Q049U2VyZ2lvIE1l
ZGluYToNCkVORDpWQUxBUk0NCkVORDpWRVZFTlQNCkVORDpWQ0FMRU5EQVINCg==

--b1=_0Ydbjw0q5812DwmCdaGWZemI0uJjjapZtobx4knv8--
',
            ),
          ),
          1 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\vendor\\phpmailer\\phpmailer\\src\\PHPMailer.php',
            'line' => 1521,
            'function' => 'postSend',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          2 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Email_messages.php',
            'line' => 119,
            'function' => 'send',
            'class' => 'PHPMailer\\PHPMailer\\PHPMailer',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          3 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\libraries\\Notifications.php',
            'line' => 147,
            'function' => 'send_appointment_saved',
            'class' => 'Email_messages',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 11,
                'create_datetime' => '2026-05-06 06:25:46',
                'update_datetime' => '2026-05-06 06:25:46',
                'book_datetime' => '2026-05-06 06:25:46',
                'start_datetime' => '2026-05-06 19:30:00',
                'end_datetime' => '2026-05-06 20:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => '5Yg9kI1dUWBw',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 15,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              2 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              3 => 
              array (
                'id' => 15,
                'create_datetime' => '2026-05-06 06:25:46',
                'update_datetime' => '2026-05-06 06:25:46',
                'first_name' => 'Sergio',
                'last_name' => 'Medina',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'sergio medina',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => 'Se ha agendado una nueva cita en su calendario.',
              6 => 'Haga clic en la cita para realizar cambios.',
              7 => 'http://localhost/easyappointments-1.5.2/index.php/calendar/reschedule/5Yg9kI1dUWBw',
              8 => 'petermarmuz@gmail.com',
              9 => 'BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//EasyAppointments//Open Source Web Scheduler//EN
CALSCALE:GREGORIAN
METHOD:PUBLISH
BEGIN:VTIMEZONE
TZID:America/Mexico_City
BEGIN:STANDARD
DTSTART:20251231T230000Z
TZOFFSETTO:-0600
TZOFFSETFROM:-0600
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
UID:ea-6512bd43d9caa6e02c990b0a82652dca
DTSTART:20260506T173000Z
DTEND:20260506T180000Z
STATUS:CONFIRMED
SUMMARY:CrossFit
DESCRIPTION:\\nProveedor\\n\\nNombre: Joel Muñoz\\nDirección de E-mail: 
 kakta@live.com.mx\\nNúmero de teléfono: 4775585545\\nDomicilio: \\nCiud
 ad: \\nCódigo postal: \\n\\nCliente\\n\\nNombre: Sergio Medina\\nDirección
  de E-mail: \\nNúmero de teléfono: \\nDomicilio: \\nCiudad: \\nCódigo p
 ostal: \\n\\nNotas\\n\\n
LOCATION:Sala Superior
DTSTAMP:20260506T042546Z
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Sergio Medina:
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=ACCEPTED;RSVP
 =FALSE;CN=Joel Muñoz:mailto:kakta@live.com.mx
ORGANIZER;CN=Joel Muñoz:mailto:kakta@live.com.mx
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T171500Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Sergio Medina:
END:VALARM
BEGIN:VALARM
TRIGGER;VALUE=DATE-TIME:20260506T163000Z
ACTION:EMAIL
SUMMARY:Alarm notification
DESCRIPTION:This is an event reminder
ATTENDEE;CUTYPE=INDIVIDUAL;ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;
 RSVP=TRUE;CN=Sergio Medina:
END:VALARM
END:VEVENT
END:VCALENDAR
',
              10 => 'Europe/Berlin',
            ),
          ),
          4 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
            'line' => 465,
            'function' => 'notify_appointment_saved',
            'class' => 'Notifications',
            'type' => '->',
            'args' => 
            array (
              0 => 
              array (
                'id' => 11,
                'create_datetime' => '2026-05-06 06:25:46',
                'update_datetime' => '2026-05-06 06:25:46',
                'book_datetime' => '2026-05-06 06:25:46',
                'start_datetime' => '2026-05-06 11:30:00',
                'end_datetime' => '2026-05-06 12:00:00',
                'location' => 'Sala Superior',
                'notes' => NULL,
                'hash' => '5Yg9kI1dUWBw',
                'color' => '#eb8687',
                'status' => 'Booked',
                'is_unavailability' => false,
                'id_users_provider' => 4,
                'id_users_customer' => 15,
                'id_services' => 2,
                'id_google_calendar' => NULL,
                'id_caldav_calendar' => NULL,
              ),
              1 => 
              array (
                'id' => 2,
                'create_datetime' => '2026-05-05 03:33:49',
                'update_datetime' => '2026-05-05 03:37:47',
                'name' => 'CrossFit',
                'duration' => '30',
                'price' => 0.0,
                'currency' => '',
                'description' => 'Clase de CrossFit',
                'color' => '#eb8687',
                'location' => 'Sala Superior',
                'availabilities_type' => 'flexible',
                'attendants_number' => 2,
                'is_private' => false,
                'id_service_categories' => NULL,
              ),
              2 => 
              array (
                'id' => 4,
                'create_datetime' => '2026-05-05 03:42:16',
                'update_datetime' => '2026-05-05 05:58:26',
                'first_name' => 'Joel',
                'last_name' => 'Muñoz',
                'email' => 'kakta@live.com.mx',
                'mobile_number' => NULL,
                'phone_number' => '4775585545',
                'address' => '',
                'city' => '',
                'state' => '',
                'zip_code' => '',
                'notes' => '',
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => NULL,
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => false,
                'ldap_dn' => NULL,
                'id_roles' => 2,
                'settings' => 
                array (
                  'username' => 'Coach_joel',
                  'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
                  'working_plan_exceptions' => '{}',
                  'notifications' => '1',
                  'google_sync' => NULL,
                  'google_token' => NULL,
                  'google_calendar' => NULL,
                  'caldav_sync' => '0',
                  'caldav_url' => NULL,
                  'caldav_username' => NULL,
                  'caldav_password' => NULL,
                  'sync_past_days' => '30',
                  'sync_future_days' => '90',
                  'calendar_view' => 'default',
                ),
                'services' => 
                array (
                  0 => 2,
                ),
              ),
              3 => 
              array (
                'id' => 15,
                'create_datetime' => '2026-05-06 06:25:46',
                'update_datetime' => '2026-05-06 06:25:46',
                'first_name' => 'Sergio',
                'last_name' => 'Medina',
                'email' => NULL,
                'mobile_number' => NULL,
                'phone_number' => '',
                'address' => '',
                'city' => '',
                'state' => NULL,
                'zip_code' => '',
                'notes' => NULL,
                'timezone' => 'America/Mexico_City',
                'language' => 'spanish',
                'custom_field_1' => 'sergio medina',
                'custom_field_2' => NULL,
                'custom_field_3' => NULL,
                'custom_field_4' => NULL,
                'custom_field_5' => NULL,
                'is_private' => '0',
                'ldap_dn' => NULL,
                'id_roles' => 3,
              ),
              4 => 
              array (
                'company_name' => 'Be Fit',
                'company_link' => 'https://www.instagram.com/be_fit_brisas/',
                'company_email' => 'contacto@asysbit.com',
                'company_color' => '#ffa200',
                'date_format' => 'DMY',
                'time_format' => 'regular',
              ),
              5 => false,
            ),
          ),
          5 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            'line' => 481,
            'function' => 'register',
            'class' => 'Booking',
            'type' => '->',
            'args' => 
            array (
            ),
          ),
          6 => 
          array (
            'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\index.php',
            'line' => 372,
            'args' => 
            array (
              0 => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\system\\core\\CodeIgniter.php',
            ),
            'function' => 'require_once',
          ),
        ),
         'previous' => NULL,
      )),
      1 => 'appointment-saved to admin',
      2 => 11,
    ),
  ),
  2 => 
  array (
    'file' => 'C:\\xampp\\htdocs\\easyappointments-1.5.2\\application\\controllers\\Booking.php',
    'line' => 465,
    'function' => 'notify_appointment_saved',
    'class' => 'Notifications',
    'type' => '->',
    'args' => 
    array (
      0 => 
      array (
        'id' => 11,
        'create_datetime' => '2026-05-06 06:25:46',
        'update_datetime' => '2026-05-06 06:25:46',
        'book_datetime' => '2026-05-06 06:25:46',
        'start_datetime' => '2026-05-06 11:30:00',
        'end_datetime' => '2026-05-06 12:00:00',
        'location' => 'Sala Superior',
        'notes' => NULL,
        'hash' => '5Yg9kI1dUWBw',
        'color' => '#eb8687',
        'status' => 'Booked',
        'is_unavailability' => false,
        'id_users_provider' => 4,
        'id_users_customer' => 15,
        'id_services' => 2,
        'id_google_calendar' => NULL,
        'id_caldav_calendar' => NULL,
      ),
      1 => 
      array (
        'id' => 2,
        'create_datetime' => '2026-05-05 03:33:49',
        'update_datetime' => '2026-05-05 03:37:47',
        'name' => 'CrossFit',
        'duration' => '30',
        'price' => 0.0,
        'currency' => '',
        'description' => 'Clase de CrossFit',
        'color' => '#eb8687',
        'location' => 'Sala Superior',
        'availabilities_type' => 'flexible',
        'attendants_number' => 2,
        'is_private' => false,
        'id_service_categories' => NULL,
      ),
      2 => 
      array (
        'id' => 4,
        'create_datetime' => '2026-05-05 03:42:16',
        'update_datetime' => '2026-05-05 05:58:26',
        'first_name' => 'Joel',
        'last_name' => 'Muñoz',
        'email' => 'kakta@live.com.mx',
        'mobile_number' => NULL,
        'phone_number' => '4775585545',
        'address' => '',
        'city' => '',
        'state' => '',
        'zip_code' => '',
        'notes' => '',
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => NULL,
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => false,
        'ldap_dn' => NULL,
        'id_roles' => 2,
        'settings' => 
        array (
          'username' => 'Coach_joel',
          'working_plan' => '{"sunday":null,"monday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"tuesday":null,"wednesday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"thursday":null,"friday":{"start":"09:00","end":"12:00","breaks":[{"start":"14:30","end":"15:00"}]},"saturday":null}',
          'working_plan_exceptions' => '{}',
          'notifications' => '1',
          'google_sync' => NULL,
          'google_token' => NULL,
          'google_calendar' => NULL,
          'caldav_sync' => '0',
          'caldav_url' => NULL,
          'caldav_username' => NULL,
          'caldav_password' => NULL,
          'sync_past_days' => '30',
          'sync_future_days' => '90',
          'calendar_view' => 'default',
        ),
        'services' => 
        array (
          0 => 2,
        ),
      ),
      3 => 
      array (
        'id' => 15,
        'create_datetime' => '2026-05-06 06:25:46',
        'update_datetime' => '2026-05-06 06:25:46',
        'first_name' => 'Sergio',
        'last_name' => 'Medina',
        'email' => NULL,
        'mobile_number' => NULL,
        'phone_number' => '',
        'address' => '',
        'city' => '',
        'state' => NULL,
        'zip_code' => '',
        'notes' => NULL,
        'timezone' => 'America/Mexico_City',
        'language' => 'spanish',
        'custom_field_1' => 'sergio medina',
        'custom_field_2' => NULL,
        'custom_field_3' => NULL,
        'custom_field_4' => NULL,
        'custom_field_5' => NULL,
        'is_private' => '0',
        'ldap_dn' => NULL,
        'id_roles' => 3,
      ),
      4 => 
      array (
        'company_name' => 'Be Fit',
        'company_link' => 'https://www.instagram.com/be_fit_brisas/',
        'company_email' => 'contacto@asysbit.com',
        'company_color' => '#ffa200',
        'date_format' => 'DMY',
        'time_format' => 'regular',
      ),
      5 => false,
    ),
  ),
)
