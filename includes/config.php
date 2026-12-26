<?php
/**
 * Site config and shared helpers.
 * Edit values here only.
 */

$SITE = [
  'name'        => 'The Loaf',
  'long_name'   => 'The Loaf Italian Restaurant',
  'tagline'     => 'A small kitchen in downtown Fernie.',
  'description' => 'Brunch plates, fresh pasta, and Contemporary Neapolitan Pizza in downtown Fernie, BC.',
  'phone'       => '+1 (250) 423-7702',
  'phone_link'  => '+12504237702',
  'email'       => 'hello@theloaf.ca',
  'address'     => [
    'street'  => '641 2nd Avenue',
    'city'    => 'Fernie',
    'region'  => 'BC',
    'postal'  => 'V0B 1M0',
    'country' => 'Canada',
  ],
  'hours' => [
    'Monday'    => '10am – 10pm',
    'Tuesday'   => '10am – 10pm',
    'Wednesday' => '10am – 10pm',
    'Thursday'  => '10am – 10pm',
    'Friday'    => '10am – 10pm',
    'Saturday'  => '10am – 10pm',
    'Sunday'    => '10am – 10pm',
  ],
  'order_url'   => 'https://order.tbdine.com/pickup/49909/',
  'map_embed'   => 'https://maps.google.com/maps?width=100%25&height=600&hl=en&q=641%202nd%20Avenue%20Fernie%20BC&t=&z=15&ie=UTF8&iwloc=B&output=embed',
  'map_link'    => 'https://maps.google.com/?q=641+2nd+Avenue+Fernie+BC',
];

/**
 * Load menu data once and reuse.
 */
function loadMenu(): array {
  static $menu = null;
  if ($menu === null) {
    $path = __DIR__ . '/../data/menu.json';
    $menu = json_decode(file_get_contents($path), true);
  }
  return $menu;
}

/**
 * Path helper for assets, useful if site moves to subdirectory.
 */
function asset(string $rel): string {
  return 'assets/' . ltrim($rel, '/');
}
