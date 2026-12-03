
<?php $__env->startSection('title', 'Cadastrar'); ?>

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
  </div>
  <h1 class="ms-auto me-auto mt-3" style="width: 500px"><b>Cadastrar-se</b></h1>
  <h2 class="ms-auto me-auto mt-3" style="width: 500px"><small>Crie uma conta para acessar o sistema.</small></h2>
    <form action="<?php echo e(route('cadastro.post')); ?>" method="POST" class="ms-auto me-auto mt-3" style="width: 500px">
        <?php echo csrf_field(); ?>
  <div class="mb-3 mt-3">
    <label class="form-label">Nome de Usuário</label>
    <input type="text" class="form-control" name="name" placeholder="Digite seu nome de usuário">
  <div class="mb-3 mt-3">
    <label class="form-label">Senha</label>
    <input type="password" class="form-control" name="password" placeholder="Digite sua senha">
  </div>
  <button type="submit" class="btn-solid theme-primary">Cadastrar</button>
</form>
  <a href="<?php echo e(route('login')); ?>" class="btn btn-dark">Voltar</a>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\projetoWeb\projetoWeb\projetoWeb\resources\views/cadastro.blade.php ENDPATH**/ ?>