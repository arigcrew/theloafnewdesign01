<?php
/**
 * Menu renderer.
 * Receives the section array and outputs editorial-styled HTML.
 */

function renderTags(?array $tags): string {
  if (!$tags) return '';
  $out = '<span class="dish__tags">';
  foreach ($tags as $t) $out .= '<span>' . htmlspecialchars($t) . '</span>';
  $out .= '</span>';
  return $out;
}

function renderDish(array $dish): string {
  $price = isset($dish['price']) ? '<div class="dish__price">' . htmlspecialchars($dish['price']) . '</div>' : '';
  $name  = '<div class="dish__name">' . htmlspecialchars($dish['name']) . renderTags($dish['tags'] ?? null) . '</div>';
  $desc  = !empty($dish['description']) ? '<div class="dish__desc">' . htmlspecialchars($dish['description']) . '</div>' : '';
  return '<article class="dish">' . $name . $price . $desc . '</article>';
}

function renderExtras(array $extras): string {
  $out  = '<div class="extras">';
  $out .= '<div class="extras__title">' . htmlspecialchars($extras['title']) . '</div>';
  if (!empty($extras['subtitle'])) {
    $out .= '<div class="extras__subtitle">' . htmlspecialchars($extras['subtitle']) . '</div>';
  }
  $out .= '<ul class="extras__list">';
  foreach (($extras['items'] ?? []) as $item) {
    $price = isset($item['price']) ? '<span>$' . htmlspecialchars($item['price']) . '</span>' : '<span></span>';
    $desc  = !empty($item['description']) ? ' — ' . htmlspecialchars($item['description']) : '';
    $out .= '<li><span>' . htmlspecialchars($item['name']) . $desc . '</span>' . $price . '</li>';
  }
  $out .= '</ul>';
  if (!empty($extras['footnotes'])) {
    $out .= '<ul class="extras__notes">';
    foreach ($extras['footnotes'] as $note) {
      $out .= '<li>' . htmlspecialchars($note) . '</li>';
    }
    $out .= '</ul>';
  }
  $out .= '</div>';
  return $out;
}

function renderSubsection(array $sub): string {
  $note = !empty($sub['note']) ? '<div class="subsection__note">' . htmlspecialchars($sub['note']) . '</div>' : '';
  $priceLabel = !empty($sub['price']) ? '<div class="subsection__note">All $' . htmlspecialchars($sub['price']) . '</div>' : '';

  $out  = '<div class="subsection">';
  $out .= '<div class="subsection__head">';
  $out .= '<h3 class="subsection__title">' . htmlspecialchars($sub['title']) . '</h3>';
  $out .= $note . $priceLabel;
  $out .= '</div>';
  $out .= '<ul class="subsection__list">';
  foreach (($sub['items'] ?? []) as $item) {
    $price = isset($item['price']) ? '<span class="price">$' . htmlspecialchars($item['price']) . '</span>' : '<span class="price"></span>';
    $line  = '<li><span class="name">' . htmlspecialchars($item['name']);
    if (!empty($item['description'])) {
      $line .= '<span class="subsection__desc">' . htmlspecialchars($item['description']) . '</span>';
    }
    $line .= '</span>' . $price . '</li>';
    $out .= $line;
  }
  $out .= '</ul>';
  $out .= '</div>';
  return $out;
}

function renderSection(array $section, int $index): string {
  $id    = htmlspecialchars($section['id']);
  $title = htmlspecialchars($section['title']);
  $note  = !empty($section['note'])  ? '<p class="menu-section__note">'  . htmlspecialchars($section['note'])  . '</p>' : '';
  $intro = !empty($section['intro']) ? '<p class="menu-section__intro">' . htmlspecialchars($section['intro']) . '</p>' : '';

  $body = '';
  if (!empty($section['items'])) {
    $body .= '<div class="dishes">';
    foreach ($section['items'] as $dish) $body .= renderDish($dish);
    $body .= '</div>';
  }
  if (!empty($section['subsections'])) {
    foreach ($section['subsections'] as $sub) $body .= renderSubsection($sub);
  }
  if (!empty($section['extras'])) {
    $body .= renderExtras($section['extras']);
  }

  $idxLabel = str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT);

  return <<<HTML
<section class="menu-section" id="menu-{$id}" data-reveal>
  <div class="menu-section__head">
    <h3 class="menu-section__title">{$title}</h3>
    <div class="menu-section__meta">
      <div class="eyebrow">Section · {$idxLabel}</div>
      {$intro}
      {$note}
    </div>
  </div>
  {$body}
</section>
HTML;
}
