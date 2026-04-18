<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('Auth/register', 'Auth::registerView'); // menampilkan form register
$routes->post('Auth/register', 'Auth::register');    // proses register
$routes->get('Admin', 'Admin::index');
$routes->get('home', 'Home::index');
$routes->get('kontak', 'Kontak::index');
$routes->post('kontak/send', 'Kontak::sendMessage');
$routes->get('berita', 'Berita::index');
$routes->get('berita', 'BeritaUser::index');
$routes->get('tentang', 'Tentang::index');
$routes->get('struktur', 'Struktur::index');
$routes->get('struktur', 'StrukturUser::index');
$routes->get('galeri', 'Galeri::index');
$routes->get('galeri', 'GaleriAdmin::index');
$routes->get('sejarah', 'Sejarah::index');
$routes->get('pengaturan', 'Pengturan::index');
$routes->get('dusun', 'Dusun::index');
$routes->get('penduduk', 'Penduduk::index');
$routes->get('berita/detail/(:num)', 'BeritaUser::detail/$1');
$routes->post('komentar/simpan', 'Komentar::simpan');
$routes->get('Setting/edit_user/(:num)', 'Setting::edit_user/$1');
$routes->post('Setting/update_user/(:num)', 'Setting::update_user/$1');
$routes->get('kontak_resmi', 'KontakResmi::index');

