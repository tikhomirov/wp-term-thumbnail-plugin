<?php

// Standalone regression for the edited_* callback used by wp_update_term (REST included).
require __DIR__ . '/../classes/TermThumbnail.php';
function add_action(...$args) {}
function get_term_meta($id, $key, $single) { return $GLOBALS['meta'][$key] ?? ''; }
function update_term_meta($id, $key, $value) { $GLOBALS['meta'][$key] = $value; }
function delete_term_meta($id, $key) { unset($GLOBALS['meta'][$key]); }
require __DIR__ . '/../includes/functions.php';

$plugin = (new ReflectionClass(classes\TermThumbnail::class))->newInstanceWithoutConstructor();
$cases = [
    'REST description update preserves legacy images' => [[], ['default_cover' => '34', 'term_image_id' => '12']],
    'manual form save maps taxonomy_image to default_cover' => [['taxonomy_image' => '56', 'term_image_id' => '78'], ['default_cover' => 56, 'term_image_id' => 78]],
    'partial icon update preserves cover' => [['term_image_id' => '78'], ['default_cover' => '34', 'term_image_id' => 78]],
    'partial cover update preserves icon' => [['taxonomy_image' => '56'], ['default_cover' => 56, 'term_image_id' => '12']],
    'explicit empty form fields clear images' => [['taxonomy_image' => '', 'term_image_id' => ''], ['default_cover' => 0, 'term_image_id' => 0]],
];
foreach ($cases as $label => [$post, $expected]) {
    $GLOBALS['meta'] = ['default_cover' => '34', 'term_image_id' => '12'];
    $_POST = $post;
    $plugin->updated_term_image(1);
    if ($GLOBALS['meta'] !== $expected || (int) get_default_post_thumbnail_id(1) !== (int) $expected['default_cover']) {
        throw new RuntimeException($label);
    }
}
printf("Passed %d term image save cases.\n", count($cases));
