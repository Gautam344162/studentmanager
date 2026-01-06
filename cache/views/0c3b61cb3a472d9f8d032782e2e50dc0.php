

<?php $__env->startSection('content'); ?>
    <h2>Add Student</h2>

    <form method="post" action="index.php?page=student&action=create">
        <p>
            <label>Name</label><br>
            <input type="text" name="name" required>
        </p>
        <p>
            <label>Email</label><br>
            <input type="email" name="email" required>
        </p>
        <p>
            <label>Course</label><br>
            <input type="text" name="course" required>
        </p>
        <p>
            <button type="submit" class="btn btn-primary">Save</button>
        </p>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\workshop8\app\views/students/create.blade.php ENDPATH**/ ?>