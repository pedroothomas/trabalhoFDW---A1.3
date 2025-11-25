<?php
include "db.php";

$result = $con->query("SELECT * FROM contatos ORDER BY data_envio DESC");
?>

<div class="card p-3">
    <h4>Contatos Recebidos</h4>

    <table class="table table-striped mt-3">
        <thead>
            <tr>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Tipo</th>
                <th>Recebido em</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            <?php while ($c = $result->fetch_assoc()): ?>
            <tr class="<?= $c['lido'] ? '' : 'table-warning' ?>">
                <td><?= $c['nome'] ?></td>
                <td><?= $c['email'] ?></td>
                <td><?= ucfirst($c['tipo']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($c['data_envio'])) ?></td>

                <td>
                    <?php if ($c['lido']): ?>
                        <span class="badge bg-success">LIDO</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">PENDENTE</span>
                    <?php endif; ?>
                </td>

                <td>
                    <?php if (!$c['lido']): ?>
                        <a href="acoes.php?acao=lido_cont&id=<?= $c['id'] ?>" 
                           class="btn btn-sm btn-success">✔</a>
                    <?php endif; ?>

                    <a href="acoes.php?acao=del_cont&id=<?= $c['id'] ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Excluir este contato?')">🗑</a>
                </td>
            </tr>

            <tr class="table-light">
                <td colspan="6"><strong>Mensagem:</strong> <?= $c['mensagem'] ?></td>
            </tr>

            <?php endwhile; ?>
        </tbody>
    </table>
</div>