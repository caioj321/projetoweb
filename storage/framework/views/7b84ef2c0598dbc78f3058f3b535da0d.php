
<?php $__env->startSection('title', 'Menu Principal'); ?>
<?php $__env->startSection('content'); ?>

<div>
    <div class="d-flex flex-column justify-content-center align-items-center" style="min-height: 70vh;">
<h1><b>Menu Inicial, Bem vindo</b></h1><br>
    <div class="mt-5">
      <?php if($errors->any()): ?>
      <div class="col-12">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="alert alert-danger"><?php echo e($error); ?></div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
      <?php endif; ?>

      <?php if(session()->has('error')): ?>
          <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
      <?php endif; ?>
            <?php if(session()->has('sucess')): ?>
          <div class="alert alert-sucess"><?php echo e(session('sucess')); ?></div>
      <?php endif; ?>
    </div>

<a href="<?php echo e(route('livro')); ?>" class="btn btn-primary">Ver acervo</a>
<a href="<?php echo e(route('opcoes')); ?>" class="btn btn-primary">Menu de Opções</a>
<form action="<?php echo e(route('logout')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <button type="submit" class="btn btn-dark">Sair</button>
</form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\projetoWeb\projetoWeb\projetoWeb\resources\views/principal.blade.php ENDPATH**/ ?>