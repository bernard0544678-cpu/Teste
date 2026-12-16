<?php
declare(strict_types=1);

require_once __DIR__ . '/php/conexao.php';

$statusEnvio = null;
$errosValidacao = [];
$nomeValor = '';
$emailValor = '';
$assuntoValor = '';
$mensagemValor = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomeValor = trim((string) ($_POST['nome'] ?? ''));
    $emailValor = trim((string) ($_POST['email'] ?? ''));
    $assuntoValor = trim((string) ($_POST['assunto'] ?? ''));
    $mensagemValor = trim((string) ($_POST['mensagem'] ?? ''));

    if ($nomeValor === '' || mb_strlen($nomeValor) > 120) {
        $errosValidacao[] = 'Informe um nome válido (até 120 caracteres).';
    }

    if ($emailValor === '' || !filter_var($emailValor, FILTER_VALIDATE_EMAIL) || mb_strlen($emailValor) > 160) {
        $errosValidacao[] = 'Informe um endereço de e-mail válido.';
    }

    if ($assuntoValor === '' || mb_strlen($assuntoValor) > 160) {
        $errosValidacao[] = 'Informe um assunto (até 160 caracteres).';
    }

    if ($mensagemValor === '') {
        $errosValidacao[] = 'Escreva uma mensagem antes de enviar.';
    }

    if (empty($errosValidacao)) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO mensagens_contato (nome, email, assunto, mensagem) VALUES (:nome, :email, :assunto, :mensagem)'
            );
            $stmt->execute([
                ':nome'     => $nomeValor,
                ':email'    => $emailValor,
                ':assunto'  => $assuntoValor,
                ':mensagem' => $mensagemValor,
            ]);

            http_response_code(202);
            $statusEnvio = 'aceito';
            $nomeValor = '';
            $emailValor = '';
            $assuntoValor = '';
            $mensagemValor = '';
        } catch (PDOException $e) {
            error_log('Erro ao salvar mensagem em solucao_alonso: ' . $e->getMessage());
            http_response_code(500);
            $statusEnvio = 'erro_banco';
            $errosValidacao[] = 'Não foi possível registrar a mensagem no banco de dados no momento.';
        }
    } else {
        http_response_code(400);
        $statusEnvio = 'erro_validacao';
    }
}

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contato | Beatriz Rocha Alonzo</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="nav-container">
      <a class="brand-marca" href="index.html">
        <span class="brand-nome">Beatriz Rocha Alonzo</span>
        <span class="brand-subtitulo">Portfólio Acadêmico e Profissional</span>
      </a>
      <nav aria-label="Navegação principal">
        <ul class="nav-menu">
          <li><a class="nav-link" href="index.html">Sobre</a></li>
          <li><a class="nav-link" href="tres-anos.html">3 Anos</a></li>
          <li><a class="nav-link" href="projetos.html">Projetos</a></li>
          <li><a class="nav-link" href="carreira.html">Carreira/Entrevista</a></li>
          <li><a class="nav-link ativo" href="contato.php" aria-current="page">Contato</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="site-main">
    <section class="cabecalho-pagina">
      <span class="tag-secao">Página 5 &bull; Contato</span>
      <h1 class="titulo-pagina">Formulário de Contato</h1>
      <p class="descricao-pagina">Envio de mensagens via método POST com processamento em PHP ($_POST), resposta HTTP 202 (Accepted) e armazenamento seguro via Prepared Statements no banco solucao_alonso.</p>
    </section>

    <section class="flex-row-wrap" aria-label="Formulário e informações de contato">
      <article class="card_alonso flex-col-2">
        <h2 class="card-titulo">Enviar Mensagem</h2>

        <?php if ($statusEnvio === 'aceito'): ?>
          <div class="nota-escopo" role="status">
            <strong>Mensagem recebida (HTTP 202 Accepted):</strong> Sua mensagem foi registrada no banco de dados <code>solucao_alonso</code>.
          </div>
        <?php endif; ?>

        <?php if (!empty($errosValidacao)): ?>
          <div class="citacao-psicanalise" role="alert">
            <strong>Verifique os campos abaixo:</strong>
            <ul class="lista-detalhes" style="margin-top: 0.4rem;">
              <?php foreach ($errosValidacao as $erro): ?>
                <li><?= e($erro) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form class="form-contato" method="POST" action="contato.php">
          <div class="campo-grupo">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" maxlength="120" required value="<?= e($nomeValor) ?>" placeholder="Seu nome completo">
          </div>

          <div class="campo-grupo">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" maxlength="160" required value="<?= e($emailValor) ?>" placeholder="seu.email@exemplo.com">
          </div>

          <div class="campo-grupo">
            <label for="assunto">Assunto</label>
            <input type="text" id="assunto" name="assunto" maxlength="160" required value="<?= e($assuntoValor) ?>" placeholder="Assunto da mensagem">
          </div>

          <div class="campo-grupo">
            <label for="mensagem">Mensagem</label>
            <textarea id="mensagem" name="mensagem" required placeholder="Escreva sua mensagem..."><?= e($mensagemValor) ?></textarea>
          </div>

          <button class="btn-ambar" type="submit">Enviar mensagem</button>
        </form>
      </article>

      <article class="card_alonso flex-col-2">
        <h2 class="card-titulo">Canais Divulgados</h2>
        <p>Nenhum e-mail profissional ou perfil externo adicional foi informado até o momento para divulgação nesta página.</p>
        <div class="nota-escopo">
          <strong>Registro do sistema:</strong> As mensagens enviadas pelo formulário são gravadas diretamente na tabela <code>mensagens_contato</code> do banco <code>solucao_alonso</code>.
        </div>
      </article>
    </section>
  </main>

  <footer class="site-footer">
    <div class="footer-container">
      <p>Beatriz Rocha Alonzo &bull; Ensino Médio Técnico em ADS &bull; E.E. Augusto de Lima (Nova Lima/MG)</p>
      <div class="footer-links">
        <a href="index.html">Sobre</a>
        <a href="tres-anos.html">3 Anos</a>
        <a href="projetos.html">Projetos</a>
        <a href="carreira.html">Carreira/Entrevista</a>
        <a href="contato.php">Contato</a>
      </div>
    </div>
  </footer>
</body>
</html>
