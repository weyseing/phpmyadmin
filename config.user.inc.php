<?php
/* phpMyAdmin config for multiple servers */

$i = 0;

/* server 1 */
$i++;
$cfg['Servers'][$i]['host'] = 'mysql';
$cfg['Servers'][$i]['port'] = '3306';
$cfg['Servers'][$i]['auth_type'] = 'cookie';

/* server 2 */
$i++;
$cfg['Servers'][$i]['host'] = 'mysql_2';
$cfg['Servers'][$i]['port'] = '3306';
$cfg['Servers'][$i]['auth_type'] = 'cookie';

/* general settings */
$cfg['MaxRows'] = 5000;
$cfg['UploadDir'] = '';
$cfg['SaveDir'] = '';
$cfg['PmaAbsoluteUri'] = '';
