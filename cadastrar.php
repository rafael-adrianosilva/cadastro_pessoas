<?php
$svname = "localhost";
$user = "root";
$password = "";
$db = "atv1";
$porta = 3308;

$conn = mysqli_connect($svname, $user, $password, $db, $porta);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar</title>
    <style>
        :root {
            --bg: #0f172a;
            --card: #111827;
            --text: #e5e7eb;
            --muted: #9ca3af;
            --primary: #22c55e;
            --primary-dark: #16a34a;
            --border: #1f2937;
            --focus: #38bdf8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(1200px 600px at 10% 0%, #1f2937 0%, #0f172a 45%, #0b1120 100%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }

         a{
            text-decoration: none;
            color: var(--focus);
            transition: 0.4s;
        }

        a:hover{
            transition: 0.4s;
            color: #056087;
        }

        .page {
            width: 100%;
            max-width: 900px;
        }

        .card {
            background: linear-gradient(180deg, rgba(17, 24, 39, 0.95) 0%, rgba(17, 24, 39, 0.9) 100%);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(6px);
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 26px;
            font-weight: 700;
        }

        .header p {
            margin: 6px 0 0 0;
            color: var(--muted);
        }

        form {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px 20px;
        }

        label {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 6px;
            display: block;
        }

        input,
        select {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #0b1220;
            color: var(--text);
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input::placeholder {
            color: #6b7280;
        }

        input:focus,
        select:focus {
            border-color: var(--focus);
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
        }

        .full {
            grid-column: 1 / -1;
        }

        .actions {
            grid-column: 1 / -1;
            display: flex;
            justify-content: flex-end;
            margin-top: 8px;
        }

        button {
            padding: 12px 24px;
            background: var(--primary);
            border: none;
            border-radius: 10px;
            color: #052e16;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.1s ease;
        }

        button:hover {
            background: var(--primary-dark);
        }

        button:active {
            transform: translateY(1px);
        }

        @media (max-width: 720px) {
            form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <a href="index.html"><- Voltar</a>
    <div class="page">
        <div class="card">
            <div class="header">
                <div>
                    <h1>Cadastro</h1>
                    <p>Preencha os dados abaixo para concluir seu cadastro.</p>
                </div>
            </div>
            <form method="post" enctype="multipart/form-data">
        <div class="nome">
            <label>Nome:</label>
            <input type="text" name="nome" placeholder="Insira seu nome" required>
        </div>
        <div class="nascimento">
            <label>Nascimento:</label>
            <input type="date" name="nascimento" required>
        </div>
        <div class="cpf">
            <label>Cpf:</label>
            <input type="text" name="cpf" placeholder="Insira seu cpf" required>
        </div>
        <div class="genero">
            <label>Gênero:</label>
            <select name="genero" required>
                <option value="" disabled selected>Selecione uma opção</option>
                <option value="masculino">Masculino</option>
                <option value="feminino">Feminino</option>
                <option value="outro">Outro</option>
            </select>
        </div>
        <div class="email">
            <label>E-mail:</label>
            <input type="email" name="email" placeholder="Insira seu email" required>
        </div>
        <div class="nome">
            <label>Celular:</label>
            <input type="tel" name="celular" placeholder="(**) 9****-****" required>
        </div>
        <div class="nome">
            <label>Telefone (Opcional):</label>
            <input type="tel" name="telefone" placeholder="Número de Telefone Fixo">
        </div>
        <div class="nome">
            <label>Endereço:</label>
            <input type="text" name="endereco" placeholder="Insira seu endereço">
        </div>
        <div class="nome">
            <label>Numero:</label>
            <input type="number" name="numero" placeholder="Número da Casa">
        </div>
        <div class="nome">
            <label>Cep:</label>
            <input type="number" name="cep" placeholder="Insira seu CEP">
        </div>
        <div class="nome">
            <label>Complemento:</label>
            <input type="text" name="complemento" placeholder="Casa, Apartamento..." required>
        </div>
        <div class="nome">
            <label>Cidade:</label>
            <input type="text" name="cidade" placeholder="Insira sua Cidade">
        </div>
        <div class="nome">
            <label>Estado:</label>
            <select name="estado" id="estado">
                <option value="" selected disabled>Selecione um estado</option>
                <option value="AC">Acre</option>
                <option value="AL">Alagoas</option>
                <option value="AP">Amapá</option>
                <option value="AM">Amazonas</option>
                <option value="BA">Bahia</option>
                <option value="CE">Ceará</option>
                <option value="DF">Distrito Federal</option>
                <option value="ES">Espírito Santo</option>
                <option value="GO">Goiás</option>
                <option value="MA">Maranhão</option>
                <option value="MT">Mato Grosso</option>
                <option value="MS">Mato Grosso do Sul</option>
                <option value="MG">Minas Gerais</option>
                <option value="PA">Pará</option>
                <option value="PB">Paraíba</option>
                <option value="PR">Paraná</option>
                <option value="PE">Pernambuco</option>
                <option value="PI">Piauí</option>
                <option value="RJ">Rio de Janeiro</option>
                <option value="RN">Rio Grande do Norte</option>
                <option value="RS">Rio Grande do Sul</option>
                <option value="RO">Rondônia</option>
                <option value="RR">Roraima</option>
                <option value="SC">Santa Catarina</option>
                <option value="SP">São Paulo</option>
                <option value="SE">Sergipe</option>
                <option value="TO">Tocantins</option>
            </select>
        </div>
        <div class="nome">
            <label>Tamanho Camisa:</label>
            <input type="text" name="tamanho" placeholder="Tamanho de camisa que usa">
        </div>

        <div class="actions">
            <button type="submit">Cadastrar</button>
        </div>
    </form>
        </div>
    </div>
</body>

</html>


<?php 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $nascimento = $_POST['nascimento'];
    $cpf = $_POST['cpf'];
    $genero = $_POST['genero'];
    $email = $_POST['email'];
    $celular = $_POST['celular'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];
    $numero = $_POST['numero'];
    $cep = $_POST['cep'];
    $complemento = $_POST['complemento'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $tamanho = $_POST['tamanho'];

    $sql = "INSERT INTO cadastro(
    cadastronome,
    cadastrocpf,
    cadastronascimento,
    cadastrogenero,
    cadastroemail,
    cadastrocelular,
    cadastrotelefone,
    cadastrocep,
    cadastroendereco,
    cadastronumero,
    cadastrocomplemento,
    cadastrocidade,
    cadastroestado,
    cadastrocamisa
    ) VALUES
    ('$nome', '$cpf', '$nascimento', '$genero', '$email', '$celular', '$telefone', '$cep', '$endereco', '$numero', '$complemento', '$cidade', '$estado', '$tamanho')";

    mysqli_query($conn, $sql);
    mysqli_close($conn);
}

?>