<?php

// Application 'atlas', environment 'dev'.
$aliases['dev'] = array (
  'root' => '/var/www/html/atlas.dev/docroot',
  'ac-site' => 'atlas',
  'ac-env' => 'dev',
  'ac-realm' => 'prod',
  'uri' => 'https://atlasdev.prod.acquia-sites.com',
  'path-aliases' => 
  array (
    '%drush-script' => 'drush8',
  ),
  'dev.livedev' => 
  array (
    'parent' => '@atlas.dev',
    'root' => '/mnt/gfs/atlas.dev/livedev/docroot',
  ),
  'remote-host' => 'atlasdev.ssh.prod.acquia-sites.com',
  'remote-user' => 'atlas.dev',
);

// Application 'atlas', environment 'prod'.
$aliases['prod'] = array (
  'root' => '/var/www/html/atlas.prod/docroot',
  'ac-site' => 'atlas',
  'ac-env' => 'prod',
  'ac-realm' => 'prod',
  'uri' => 'https://www.treatmentatlas.org',
  'path-aliases' => 
  array (
    '%drush-script' => 'drush8',
  ),
  'prod.livedev' => 
  array (
    'parent' => '@atlas.prod',
    'root' => '/mnt/gfs/atlas.prod/livedev/docroot',
  ),
  'remote-host' => 'atlas.ssh.prod.acquia-sites.com',
  'remote-user' => 'atlas.prod',
);

// Application 'atlas', environment 'ra'.
$aliases['ra'] = array (
  'root' => '/var/www/html/atlas.ra/docroot',
  'ac-site' => 'atlas',
  'ac-env' => 'ra',
  'ac-realm' => 'prod',
  'uri' => 'atlasra.prod.acquia-sites.com',
  'path-aliases' => 
  array (
    '%drush-script' => 'drush8',
  ),
  'ra.livedev' => 
  array (
    'parent' => '@atlas.ra',
    'root' => '/mnt/gfs/atlas.ra/livedev/docroot',
  ),
  'remote-host' => 'atlasra.ssh.prod.acquia-sites.com',
  'remote-user' => 'atlas.ra',
);

// Application 'atlas', environment 'test'.
$aliases['test'] = array (
  'root' => '/var/www/html/atlas.test/docroot',
  'ac-site' => 'atlas',
  'ac-env' => 'test',
  'ac-realm' => 'prod',
  'uri' => 'https://atlasstg.prod.acquia-sites.com',
  'path-aliases' => 
  array (
    '%drush-script' => 'drush8',
  ),
  'test.livedev' => 
  array (
    'parent' => '@atlas.test',
    'root' => '/mnt/gfs/atlas.test/livedev/docroot',
  ),
  'remote-host' => 'atlasstg.ssh.prod.acquia-sites.com',
  'remote-user' => 'atlas.test',
);

