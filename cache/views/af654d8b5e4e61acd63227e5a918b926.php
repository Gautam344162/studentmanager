<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f5f5f5; margin:0; padding:20px; }
        .wrapper { max-width:900px; margin:0 auto; background:#fff; padding:20px; border-radius:6px; }
        header { margin-bottom:15px; }
        a { text-decoration:none; color:#0066cc; }
        table { width:100%; border-collapse:collapse; margin-top:10px; }
        th, td { border:1px solid #ddd; padding:8px; }
        th { background:#f0f0f0; }
        .btn { padding:6px 10px; border-radius:3px; border:1px solid #ccc; font-size:13px; }
        .btn-primary { background:#0077cc; color:#fff; border-color:#0062a5; }
    </style>
</head>
<body>
<div class="wrapper">
    <header>
        <h1>Student Management</h1>
        <a href="index.php?page=student">Home</a> |
        <a href="index.php?page=student&action=create">Add Student</a>
    </header>

    <?php echo $__env->yieldContent('content'); ?>
</div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\workshop8\app\views/layouts/master.blade.php ENDPATH**/ ?>