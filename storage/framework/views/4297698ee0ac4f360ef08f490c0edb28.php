
<?php $__env->startSection('title', 'Menu de Opções'); ?>

<?php $__env->startSection('content'); ?>
<div>
    <h1 class="ms-auto me-auto mt-3" style="width: 500px"><b>Alteração de Credênciais</b></h1>
    <h2 class="ms-auto me-auto mt-3" style="width: 500px"><small>Altere seu nome e senha.</small></h2>
    <form action="<?php echo e(route('alterar.put')); ?>" method="POST" class="ms-auto me-auto mt-3" style="width: 500px">
        <?php echo csrf_field(); ?>
        <?php echo method_field("PUT"); ?>
        <div class="mb-3 mt-3">
        <label class="form-label">Digite seu ID</label>
        <input type="text" name="id" class="form-control" placeholder="digite o seu ID" required>
        <div class="mb-3 mt-3">
        <label class="form-label">Novo Nome de Usuário</label>
        <input type="text" name="name" class="form-control" placeholder="Digite um nome" required>
        <div class="mb-3 mt-3">
        <label class="form-label">Nova Senha</label>
        <input type="password" name="password" class="form-control" placeholder="Digite uma senha" required>
        </div>
        <input type="submit" name="acacete" value="Alterar Dados" class="btn-solid theme-primary">
    </form>
    <a href="<?php echo e(route('opcoes')); ?>" class="btn btn-dark">Voltar</a>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\projetoWeb\projetoWeb\projetoWeb\resources\views/alterar.blade.php ENDPATH**/ ?>