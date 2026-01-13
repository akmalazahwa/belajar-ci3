<?php
// Component Properties
$active = isset($active) ? $active : false;
$icon = isset($icon) ? $icon : '';
$href = isset($href) ? $href : '#';
$label = isset($label) ? $label : '';
$classes = isset($classes) ? $classes : '';

// Default classes based on active state
$baseClasses = 'flex items-center gap-2 px-4 py-2 rounded-lg font-medium transition duration-200';
$activeClasses = 'bg-blue-100 text-blue-600';
$inactiveClasses = 'text-gray-700 hover:bg-blue-50 hover:text-blue-600';

$finalClasses = $baseClasses . ' ' . ($active ? $activeClasses : $inactiveClasses) . ' ' . $classes;
?>

<a href="<?php echo $href; ?>" class="<?php echo $finalClasses; ?>">
    <?php if ($icon): ?>
        <span class="inline-block"><?php echo $icon; ?></span>
    <?php endif; ?>
    <?php echo $label; ?>
</a>