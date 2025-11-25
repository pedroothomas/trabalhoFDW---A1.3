<?php
include "db.php";

$result = $con->query("SELECT * FROM orcamentos ORDER BY data_envio DESC");
?>

<div class="card p-3">
    <h4>Orçamentos Recebidos</h4>

    <table class="table table-striped mt-3">
        <thead>
            <tr>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Serviço</th>
                <th>Telefone</th>
                <th>Cidade</th>
                <th>UF</th>
                <th>Data Serviço</th>
                <th>Enviado em</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            <?php while ($o = $result->fetch_assoc()): ?>
            <tr class="<?= $o['lido'] ? '' : 'table-warning' ?>">

                <td><?= $o['nome'] ?></td>
                <td><?= $o['email'] ?></td>
                <td><strong><?= $o['servico'] ?></strong></td>
                <td><?= $o['telefone'] ?></td>
                <td><?= $o['cidade'] ?></td>
                <td><?= $o['uf'] ?></td>
                <td><?= date('d/m/Y', strtotime($o['data_servico'])) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($o['data_envio'])) ?></td>

                <td>
                    <?php if ($o['lido']): ?>
                        <span class="badge bg-success">ACEITO</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">PENDENTE</span>
                    <?php endif; ?>
                </td>

                <td>
                    <?php if (!$o['lido']): ?>
                        <a href="acoes.php?acao=lido_orc&id=<?= $o['id'] ?>" 
                           class="btn btn-sm btn-success">✔</a>
                    <?php endif; ?>

                    <a href="acoes.php?acao=del_orc&id=<?= $o['id'] ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Excluir este orçamento?')">🗑</a>
                </td>
            </tr>

            <?php if (!empty($o['observacoes'])): ?>
            <tr class="table-light">
                <td colspan="10"><strong>Obs:</strong> <?= $o['observacoes'] ?></td>
            </tr>
            <?php endif; ?>

            <?php endwhile; ?>
        </tbody>
    </table>
</div>