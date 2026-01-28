<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar</title>
    <style>
        :root {
            --bg: #0f172a;
            --card: #111827;
            --text: #e5e7eb;
            --muted: #9ca3af;
            --border: #1f2937;
            --accent: #38bdf8;
            --row: #0b1220;
            --row-alt: #0a1020;
        }

        * {
            box-sizing: border-box;
        }

        a {
            text-decoration: none;
            color: var(--accent);
            transition: 0.4s;
        }

        a:hover {
            transition: 0.4s;
            color: #056087;
        }

        .btn-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid rgba(239, 68, 68, 0.5);
            background: rgba(239, 68, 68, 0.12);
            color: #fecaca;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
            transition: background 0.2s ease, border-color 0.2s ease, transform 0.1s ease;
        }

        .btn-delete:hover {
            background: rgba(239, 68, 68, 0.2);
            border-color: rgba(239, 68, 68, 0.8);
            color: #fee2e2;
        }

        .btn-delete:active {
            transform: translateY(1px);
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(1200px 600px at 10% 0%, #1f2937 0%, #0f172a 45%, #0b1120 100%);
            color: var(--text);
            min-height: 100vh;
            padding: 32px 16px 48px;
        }

        .page {
            width: 100%;
            margin: 0 auto;
        }

        .card {
            background: linear-gradient(180deg, rgba(17, 24, 39, 0.95) 0%, rgba(17, 24, 39, 0.9) 100%);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(6px);
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }

        .header p {
            margin: 6px 0 0 0;
            color: var(--muted);
        }

        .table-wrap {
            width: 100%;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: #0b1220;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th,
        th {
            text-align: left;
            font-size: 13px;
            color: var(--muted);
            letter-spacing: 0.02em;
            padding: 14px 12px;
            background: #0e1729;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 1;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
            color: var(--text);
            font-size: 14px;
            background: var(--row);
            word-break: break-word;
        }

        tr:nth-child(even) td {
            background: var(--row-alt);
        }

        tr:hover td {
            background: rgba(56, 189, 248, 0.08);
        }

        @media (max-width: 720px) {
            .header h1 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>
    <a href="index.html"> <- Voltar</a>
            <div class="page">
                <div class="card">
                    <div class="header">
                        <div>
                            <h1>Consulta de Cadastros</h1>
                            <p>Visualize os registros cadastrados abaixo.</p>
                        </div>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>Cpf</th>
                                    <th>Nascimento</th>
                                    <th>Gênero</th>
                                    <th>Email</th>
                                    <th>Celular</th>
                                    <th>Telefone</th>
                                    <th>Cep</th>
                                    <th>Endereço</th>
                                    <th>Numero</th>
                                    <th>Complemento</th>
                                    <th>Cidade</th>
                                    <th>Estado</th>
                                    <th>Camisa</th>
                                    <th>Botões</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $svname = "localhost";
                                $user = "root";
                                $password = "";
                                $db = "atv1";
                                $porta = 3308;

                                $conn = mysqli_connect($svname, $user, $password, $db, $porta);

                                $sql = 'SELECT * FROM cadastro';
                                $exec = mysqli_query($conn, $sql);
                                while ($row = mysqli_fetch_array($exec)) {
                                    echo "<tr>";
                                    echo "<td>" . $row['cadastronome'] . "</td>";
                                    echo "<td>" . $row['cadastrocpf'] . "</td>";
                                    echo "<td>" . $row['cadastronascimento'] . "</td>";
                                    echo "<td>" . $row['cadastrogenero'] . "</td>";
                                    echo "<td>" . $row['cadastroemail'] . "</td>";
                                    echo "<td>" . $row['cadastrocelular'] . "</td>";
                                    echo "<td>" . $row['cadastrotelefone'] . "</td>";
                                    echo "<td>" . $row['cadastrocep'] . "</td>";
                                    echo "<td>" . $row['cadastroendereco'] . "</td>";
                                    echo "<td>" . $row['cadastronumero'] . "</td>";
                                    echo "<td>" . $row['cadastrocomplemento'] . "</td>";
                                    echo "<td>" . $row['cadastrocidade'] . "</td>";
                                    echo "<td>" . $row['cadastroestado'] . "</td>";
                                    echo "<td>" . $row['cadastrocamisa'] . "</td>";
                                    echo "<td>" . '<a class="btn-delete" href="deletar.php?idcadastro='.$row['idcadastro'].'">Deletar</a>' . "</td>";
                                    echo "</tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
</body>

</html>