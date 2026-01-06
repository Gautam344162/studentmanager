

<?php $__env->startSection('content'); ?>
    <h2>All Students</h2>

    <table>
        <tr>
            <th>#ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Actions</th>
        </tr>
        <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($student['id']); ?></td>
                <td><?php echo e($student['name']); ?></td>
                <td><?php echo e($student['email']); ?></td>
                <td><?php echo e($student['course']); ?></td>
                <td>
                    <a href="index.php?page=student&action=edit&id=<?php echo e($student['id']); ?>">Edit</a> |
                    <a href="index.php?page=student&action=delete&id=<?php echo e($student['id']); ?>"
                       onclick="return confirm('Delete this student?');">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5">No students found.</td>
            </tr>
        <?php endif; ?>
    </table>

    <p>
        <a class="btn btn-primary" href="index.php?page=student&action=create">Add New Student</a>
    </p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\workshop8\app\views/students/index.blade.php ENDPATH**/ ?>