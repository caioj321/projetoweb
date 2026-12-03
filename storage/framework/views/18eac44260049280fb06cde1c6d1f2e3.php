
<?php $__env->startSection('title', 'Login'); ?>

<?php $__env->startSection('content'); ?>
<div>
    <div class="container">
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
    <div class="d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <h1 class="ms-auto me-auto mt-3" style="width: 500px"><b>Biblioteca WebTes</b></h1>
    <form action="<?php echo e(route('login.post')); ?>" method="POST" class="ms-auto me-auto mt-3" style="width: 500px">
        <?php echo csrf_field(); ?>
  <div class="mb-3 mt-3">
    <label class="form-label">Nome de Usuário</label>
    <input type="text" class="form-control" name="name" placeholder="Digite seu nome de usuário">
  <div class="mb-3 mt-3">
    <label class="form-label">Senha</label>
    <input type="password" class="form-control" name="password" placeholder="Digite sua senha">
  </div>
  <button type="submit" class="btn-solid theme-primary">Entrar</button>
</form>
<a href="/cadastro">Cadastrar-se</a>
</div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\projetoWeb\projetoWeb\projetoWeb\resources\views/login.blade.php ENDPATH**/ ?>