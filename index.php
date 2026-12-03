

<?php

require_once __DIR__ . '/includes/init.php';

exigir_login();

$produtos = $pdo->query('SELECT * FROM produtos ORDER BY nome')->fetchAll();

$titulo = 'Estoque de Maquiagem';

require_once __DIR__ . '/includes/header.php';
?>

<section class="destaques">

    <h2>Beleza e cuidado em <span>um só lugar!</span></h2>

    <p class="subtitulo">
        Organize seus produtos de maquiagem e acompanhe
        tudo o que tem disponível no estoque.
    </p>

    <div class="modelos">

        <div class="modelo">
            <div style="font-size: 55px;">💄</div>
            <h3>Batom</h3>
            <p>Diferentes cores e acabamentos para todos os estilos.</p>
        </div>

        <div class="modelo">
            <div style="font-size: 55px;">💋</div>
            <h3>Gloss</h3>
            <p>Produtos para deixar os lábios ainda mais bonitos.</p>
        </div>

        <div class="modelo">
            <div style="font-size: 55px;">🧴</div>
            <h3>Base e corretivo</h3>
            <p>Produtos essenciais para uma maquiagem completa.</p>
        </div>

    </div>

</section>

<section class="sobre">

    <h2>Sobre nossa loja</h2>

    <p>
        Nossa loja é especializada em produtos de maquiagem
        e beleza. Trabalhamos com batons, bases, gloss,
        máscaras de cílios, blushes, sombras e diversos
        outros produtos.

        Nosso objetivo é manter o estoque organizado,
        facilitar o controle das quantidades e acompanhar
        a entrada e saída dos produtos.
    </p>

</section>

<section class="estoque">

    <h2>Estoque de <span>maquiagens</span></h2>

    <p class="subtitulo">
        Confira os produtos cadastrados e suas quantidades disponíveis.
    </p>

    <p>
        <a href="produto.php">+ Cadastrar novo produto</a>
    </p>

    <?php if (!$produtos): ?>

        <p>
            Nenhum produto cadastrado.
            <a href="produto.php">Cadastre sua primeira maquiagem</a>.
        </p>

    <?php else: ?>

        <table>

            <tr>
                <th>Produto</th>
                <th>Preço</th>
                <th>Quantidade</th>
                <th>Mínimo</th>
                <th>Ações</th>
            </tr>

            <?php foreach ($produtos as $p): ?>

                <?php $baixo = $p['quantidade'] < $p['estoque_minimo']; ?>

                <tr class="<?= $baixo ? 'baixo' : '' ?>">

                    <td><?= e($p['nome']) ?></td>

                    <td>
                        R$ <?= number_format((float) $p['preco'], 2, ',', '.') ?>
                    </td>

                    <td>
                        <?= e($p['quantidade']) ?>
                        <?= $baixo ? ' (Estoque baixo)' : '' ?>
                    </td>

                    <td><?= e($p['estoque_minimo']) ?></td>

                    <td class="acoes">

                        <a href="movimentar.php?id=<?= e($p['id']) ?>">
                            Movimentar
                        </a>

                        <a href="produto.php?id=<?= e($p['id']) ?>">
                            Editar
                        </a>

                        <form method="post" action="excluir.php"
                            onsubmit="return confirm('Deseja excluir este produto?')">

                            <?= campo_csrf() ?>

                            <input type="hidden" name="id" value="<?= e($p['id']) ?>">

                            <button type="submit" class="perigo">
                                Excluir
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

    <?php endif; ?>

</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
