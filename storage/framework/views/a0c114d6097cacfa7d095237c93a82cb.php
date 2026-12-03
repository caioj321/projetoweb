
<?php $__env->startSection('title', 'Acervo de Livros'); ?>

<?php $__env->startSection('content'); ?>
<div>
    <h1 class="text-center"><b>Livros Disponíveis</b></h1>
    <p><small>Livros disponíveis no acervo são apresentados na tabela abaixo.</small></p>

    <table class="table table-striped-columns">
        <thead>
            <tr>
                <th>Código</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Número de Páginas</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $livros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $livro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($livro->id); ?></td>
                <td><?php echo e($livro->titulo); ?></td>
                <td><?php echo e($livro->autor); ?></td>
                <td><?php echo e($livro->nPaginas); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <div class="d-flex justify-content-end gap-2">
        <a href="<?php echo e(route('sugerir')); ?>" class="btn btn-primary">Sugerir Livro</a>
        <a href="<?php echo e(route('principal')); ?>" class="btn btn-dark">Voltar</a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\projetoWeb\projetoWeb\projetoWeb\resources\views/livro.blade.php ENDPATH**/ ?>