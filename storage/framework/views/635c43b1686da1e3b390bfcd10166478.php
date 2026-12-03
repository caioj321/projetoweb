
<?php $__env->startSection('title', 'Opções'); ?>

<?php $__env->startSection('content'); ?>

<div>
  <div class="d-flex flex-column justify-content-center align-items-center" style="min-height: 70vh;">
    
    <h1><b>Menu de Opções</b></h1>
    
  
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
    <a href="<?php echo e(route('alterar')); ?>" class="btn btn-secondary">Alterar Credênciais</a>
    <a href="<?php echo e(route('excluir')); ?>" class="btn btn-secondary">Excluir Conta</a>
    <a href="<?php echo e(route('principal')); ?>" class="btn btn-secondary">Voltar</a>
</div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\projetoWeb\projetoWeb\projetoWeb\resources\views/opcoes.blade.php ENDPATH**/ ?>