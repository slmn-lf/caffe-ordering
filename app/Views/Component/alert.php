<?php
$type = $type ?? 'success';
$message = $message ?? '';

$styles = [
    'success' => 'bg-green-50 border-green-200 text-green-700',
    'error'   => 'bg-red-50 border-red-200 text-red-700',
    'warning' => 'bg-yellow-50 border-yellow-200 text-yellow-700',
    'info'    => 'bg-blue-50 border-blue-200 text-blue-700',
];
$style = $styles[$type] ?? $styles['success'];
$id = 'alert-' . md5($message . $type);
?>
<div id="<?= $id ?>"
    class="flex items-start gap-2 border rounded-lg px-3 py-2 text-sm mb-4 mx-auto max-w-lg <?= $style ?>">
    <span class="flex-1"><?= esc($message) ?></span>
    <button onclick="this.parentElement.remove()"
        class="shrink-0 p-0.5 rounded hover:bg-black/5 transition-colors">
        <i data-lucide="x" class="w-3.5 h-3.5"></i>
    </button>
</div>
<script>(function(){var e=document.getElementById('<?= $id ?>');if(e)setTimeout(function(){e.remove()},5000)})();</script>
