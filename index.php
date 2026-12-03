<?php


require_once __DIR__ . '/includes/init.php';


exigir_login();


$produtos = $pdo->query('SELECT * FROM produtos ORDER BY nome')->fetchAll();


$titulo = 'Produtos';


require_once __DIR__ . '/includes/header.php';
?>


<section class="destaques">


    <h2>Modelos em <span>destaque</span></h2>


    <p class="subtitulo">
        Confira alguns dos smartphones da BLACK CELL.
    </p>


    <div class="modelos">


        <div class="modelo">
            <img src=imagens/iphone18.jpg alt="iPhone">
            <h3>iPhone 18 Pro Max</h3>
            <p>Tecnologia e desempenho em um só aparelho.</p>
            <h4>R$ 11.900,00</h4>
        </div>


        <div class="modelo">
            <img src="imagens/celular.jpg" alt="Smartphone">
            <h3>Smartphone</h3>
            <p>Praticidade e inovação para o dia a dia.</p>
            <h4>R$ 2.499,00</h4>
        </div>


        <div class="modelo">
            <img src="imagens/samsung.jpg" alt="Smartphone Samsung">
            <h3>Smartphone</h3>
            <p>Praticidade e inovação para o dia a dia.</p>
            <h4>R$ 2.500,00</h4>
        </div>


    </div>


</section>


<section class="sobre">


    <h2>Sobre a BLACK CELL</h2>


    <p>
        A BLACK CELL é uma loja especializada em tecnologia
        e smartphones. Nosso objetivo é oferecer produtos
        de qualidade, inovação e confiança aos nossos clientes.


        Trabalhamos com diferentes modelos de celulares,
        buscando sempre proporcionar uma excelente experiência.
    </p>


</section>


<?php if (!$produtos): ?>
    <p>Nenhum produto cadastrado. <a href="produto.php">Cadastre o primeiro</a>.</p>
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
                <td>R$ <?= number_format((float) $p['preco'], 2, ',', '.') ?></td>
                <td><?= e($p['quantidade']) ?><?= $baixo ? ' (estoque baixo)' : '' ?></td>
                <td><?= e($p['estoque_minimo']) ?></td>
                <td class="acoes">
                    <a href="movimentar.php?id=<?= e($p['id']) ?>">Movimentar</a>
                    <a href="produto.php?id=<?= e($p['id']) ?>">Editar</a>
                    <form method="post" action="excluir.php"
                          onsubmit="return confirm('Excluir o produto e todo o histórico dele?')">
                        <?= campo_csrf() ?>
                        <input type="hidden" name="id" value="<?= e($p['id']) ?>">
                        <button type="submit" class="perigo">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
<?php
require_once __DIR__ . '/includes/footer.php'
?>