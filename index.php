<?php
include_once("conecta.php");

$sql = "SELECT * FROM produto ORDER BY qtd DESC LIMIT 4";

$dados = mysqli_query($conexao, $sql);
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

echo "";
echo "";

if ($_SESSION['tipo'] === 'funcionario') {
    echo "";
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Loja Virtual Profissional | Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }

        a {
            text-decoration: none;
            color: #003366;
            transition: color 0.3s, opacity 0.3s;
        }

        a:hover {
            color: #007bff;
            opacity: 0.9;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #ffffff;
            padding: 10px 4%;
            border-bottom: 1px solid #e0e0e0;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            color: #003366;
            text-transform: uppercase;
        }

        .nav-links,
        .nav-icons {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a,
        .dropdown-btn {
            font-size: 15px;
            font-weight: 500;
            padding: 10px 0;
            border-bottom: 2px solid transparent;
        }

        .nav-links a:hover {
            border-color: #007bff;
        }

        .search-container {
            flex-grow: 1;
            max-width: 400px;
            margin: 0 40px;
        }

        .search-container input {
            width: 100%;
            padding: 10px 20px;
            border: 1px solid #ccc;
            border-radius: 25px;
            font-size: 15px;
            transition: all 0.3s;
        }

        .search-container input:focus {
            border-color: #007bff;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.2);
            outline: none;
        }

        .dropdown {
            position: relative;
        }

        .dropdown-btn {
            background: none;
            border: none;
            color: #003366;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #fff;
            min-width: 240px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
            border-radius: 6px;
            z-index: 200;
            flex-direction: column;
            padding: 8px 0;
        }

        .dropdown-content a {
            padding: 12px 20px;
            color: #333;
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #f0f0f0;
            color: #003366;
        }

        .submenu {
            position: relative;
        }

        .submenu-content {
            display: none;
            position: absolute;
            left: 100%;
            /* Abre para a direita */
            top: 0;
            background-color: #fff;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
            border-radius: 6px;
            min-width: 220px;
            padding: 8px 0;
        }

        .submenu:hover .submenu-content {
            display: block;
        }

        .nav-icons i {
            font-size: 20px;
            color: #003366;
            cursor: pointer;
        }

        .nav-icons i:hover {
            color: #007bff;
        }

        main {
            padding: 20px 4%;
        }


        .hero-section {
            background-color: #e3f2fd;
            color: #003366;
            padding: 80px 4%;
            text-align: center;
            border-radius: 10px;
            margin-bottom: 40px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .hero-section h1 {
            font-size: 3em;
            margin-bottom: 10px;
        }

        .hero-section p {
            font-size: 1.2em;
            margin-bottom: 30px;
        }

        .hero-button {
            background-color: #007bff;
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: background-color 0.3s;
        }

        .hero-button:hover {
            background-color: #0056b3;
            color: white;
        }

        .secao-produto h2 {
            text-align: center;
            font-size: 2em;
            color: #003366;
            margin-bottom: 30px;
            border-bottom: 3px solid #007bff;
            display: inline-block;
            padding-bottom: 5px;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }

        .grade-produto {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .cartao-produto {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .cartao-produto:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .cartao-produto img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 15px;
        }


        .titulo-produto {
            font-size: 1.2em;
            margin: 10px 0;
            color: #003366;
           
            min-height: 44px;
        }

        .descricao-produto {
            font-size: 0.9em;
            color: #666;
            margin-bottom: 15px;
            min-height: 60px;

        }

        .preco-produto {
            font-size: 1.4em;
            color: #d9534f;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .adicionar-carrinho-btn {
            background-color: #28a745;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-weight: 500;
            width: 100%;
        }

        .adicionar-carrinho-btn:hover {
            background-color: #1e7e34;
        }

        .footer {
            background-color: #003366;
            color: #ffffff;
            padding: 40px 4%;
            border-top: 5px solid #007bff;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            gap: 40px;
            flex-wrap: wrap;
        }

        .footer-section {
            min-width: 200px;
        }

        .footer-section h4 {
            font-size: 1.2em;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }

        .footer-section p,
        .footer-section ul {
            font-size: 0.95em;
            margin: 0 0 10px 0;
            padding: 0;
            list-style: none;
        }

        .footer-section a {
            color: #ccc;
        }

        .footer-section a:hover {
            color: #ffffff;
        }

        .social-icons a {
            font-size: 20px;
            margin-right: 15px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            margin-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        @media (max-width: 992px) {
            .navbar {
                flex-wrap: wrap;
                padding: 15px 20px;
            }

            .nav-links {
                display: none;
            }

            .search-container {
                order: 3;
                width: 100%;
                max-width: none;
                margin: 10px 0 0 0;
            }

            .nav-icons {
                gap: 15px;
            }

            .hero-section {
                padding: 50px 20px;
            }

            .hero-section h1 {
                font-size: 2em;
            }

            .footer-content {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <header class="navbar">
        <a href="index.php" class="logo">Zynk</a>

        <div class="nav-links">

            <div class="dropdown">
                <button class="dropdown-btn" aria-expanded="false" aria-controls="categories-menu">
                    <i class="fas fa-list"></i> Categorias
                </button>
                <div class="dropdown-content" id="categories-menu">
                    <div class="submenu">
                        <?php if (isset($_SESSION['usuario_status']) && $_SESSION['usuario_status'] == 'Funcionario'): ?>
                            
                            <a href="#">Listagens <i class="fas fa-chevron-right" style="float: right;"></i></a>
                            <div class="submenu-content">
                                <a href="listaclientes.php?cat=smartphones">Clientes</a>
                                <a href="listapedidos.php?cat=notebooks">Pedidos</a>
                                <a href="listasuporte.php?cat=tv">Suportes</a>
                            </div>
                    </div>
                <?php endif; ?>

                <a href="atendimentos.php?cat=moda"><i class="fas fa-tshirt"></i> Atendimentos</a>
                <a href="conta.php?cat=casa"><i class="fas fa-home"></i> Minha Conta</a>
                </div>
            </div>
        </div>
        </div>
        <a href="loja.php"><i class="fas fa-tags"></i> Ofertas do Dia</a>
        <a href="servicos.php"><i class="fas fa-concierge-bell"></i> Serviços</a>
        </div>

        <div class="search-container">
            <input type="text" id="site-search" placeholder="Buscar página..." onkeyup="buscarPagina(event)">
            <div id="resultados-busca"></div>
        </div>

        <div class="nav-icons">
            <a href="cadastro.php" title="Minha Conta"><i class="fas fa-user-circle"></i></a>
            <a href="loja.php" title="Meu Carrinho"><i class="fas fa-shopping-cart"></i></a>
        </div>
    </header>

    <main>

        <section class="hero-section">
            <h1>🛍️ Ofertas Exclusivas: A Tecnologia que Você Precisa!</h1>
            <p>Aproveite até 50% de desconto em toda a linha de eletrônicos neste mês.</p>
            <a href="loja.php" class="hero-button">Ver Todas as Ofertas</a>
        </section>

        <section class="product-section">
            <h2>🔥 Produtos Mais Vendidos</h2>
            <div class="grade-produto" id="gradeProduto">
                <?php
                while ($item = mysqli_fetch_array($dados)) {
                    $imagem = htmlspecialchars($item['imagem'] ?? '');

                    $descricao = nl2br(htmlspecialchars($item['descrica'] ?? ''));

                    $produto = htmlspecialchars($item['produto']);
                    $id = (int)($item['id_produto'] ?? 0);
                    $preco = (float)$item['preco'];
                    $estoque = (int)($item['qtd'] ?? 0);
                ?>
                    <div class="cartao-produto" data-produto="<?= $produto ?>">

                        <h4 class="titulo-produto"><?= $produto ?></h4>

                        <?php if (!empty($imagem)): ?>
                            <div style="width: 100%; height: 200px; overflow: hidden; display: flex; align-items: center; justify-content: center; margin-bottom: 10px;">
                                <img src="<?= $imagem ?>" alt="Imagem de <?= $produto ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            </div>
                        <?php endif; ?>

                        <p class="descricao-produto"><?= $descricao ?></p>

                        <div class="preco-produto">
                            R$ <?= number_format($preco, 2, ',', '.') ?>
                        </div>

                        <div style="margin-top:10px;">
                            <a href="loja.php" button class="adicionar-carrinho-btn"
                                data-id="<?= $id ?>"
                                data-produto="<?= htmlspecialchars($produto, ENT_QUOTES) ?>"
                                data-preco="<?= $preco ?>"
                                data-estoque="<?= $estoque ?>"
                                data-imagem="<?= htmlspecialchars($imagem, ENT_QUOTES) ?>"
                                data-descricao="<?= htmlspecialchars($descricao, ENT_QUOTES) ?>">

                                Ir Para Loja
                                </button></a>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>

        </section>

        <section class="secao-produto">

            <h2>💡 Por Que Comprar Conosco?</h2>

            <div class="grade-produto" id="vantagens-grid">

                <div class="cartao-produto" id="vantagem-card">
                    <i class="fas fa-shipping-fast fa-3x"></i>
                    <h3>Entrega Rápida</h3>
                    <p>Receba seus produtos em tempo recorde com nosso serviço de entrega prioritário.</p>
                </div>

                <div class="cartao-produto" id="vantagem-card">
                    <i class="fas fa-shield-alt fa-3x"></i>
                    <h3>Compra Segura</h3>
                    <p>Seus dados protegidos com a mais alta criptografia de ponta a ponta.</p>
                </div>

                <div class="cartao-produto" id="vantagem-card">
                    <i class="fas fa-handshake fa-3x"></i>
                    <h3>Suporte 24h</h3>
                    <p>Equipe dedicada pronta para te ajudar a qualquer hora do dia.</p>
                </div>

                <div class="cartao-produto" id="vantagem-card">
                    <i class="fas fa-money-check-alt fa-3x"></i>
                    <h3>Melhores Preços</h3>
                    <p>Garantia de menor preço e promoções imperdíveis todos os dias.</p>
                </div>

            </div>
        </section>

    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>Zynk</h4>
                <p>Nossa missão é levar a você os melhores produtos com excelência em atendimento e segurança.</p>
                <div class="social-icons">
                    <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                </div>
            </div>

            <div class="footer-section">
                <h4>Informações</h4>
                <ul>
                    <li><a href="sobre.php">Sobre Nós</a></li>
                    <li><a href="trabaconos.php">Trabalhe Conosco</a></li>
                    <li><a href="sobre.php">Termos de Uso</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Ajuda e Suporte</h4>
                <ul>
                    <li><a href="faq.php">FAQ - Perguntas Frequentes</a></li>
                    <li><a href="atendimentos.php">Fale Conosco</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Contatos</h4>
                <p><i class="fas fa-phone"></i> (55) 41 996262-9387</p>
                <p><i class="fas fa-envelope"></i> zynkempresa@gmail.com</p>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; 2025 Zynk. Todos os direitos reservados.
        </div>
    </footer>

    <script>
       
        document.querySelectorAll('.dropdown-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const menu = this.nextElementSibling;
                
                document.querySelectorAll('.dropdown-content').forEach(otherMenu => {
                    if (otherMenu !== menu) {
                        otherMenu.style.display = 'none';
                        otherMenu.parentElement.querySelector('.dropdown-btn').setAttribute('aria-expanded', 'false');
                    }
                });

                const isExpanded = this.getAttribute('aria-expanded') === 'true';
                menu.style.display = isExpanded ? 'none' : 'flex';
                this.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
            });
        });

        
        document.addEventListener('click', function(event) {
            document.querySelectorAll('.dropdown-content').forEach(menu => {
                if (!menu.parentElement.contains(event.target)) {
                    menu.style.display = 'none';
                    menu.parentElement.querySelector('.dropdown-btn').setAttribute('aria-expanded', 'false');
                }
            });
        });

        document.querySelectorAll('.submenu').forEach(submenu => {
            submenu.addEventListener('mouseover', function() {
                this.querySelector('.submenu-content').style.display = 'block';
            });
            submenu.addEventListener('mouseout', function() {
                this.querySelector('.submenu-content').style.display = 'none';
            });
        });

        document.querySelector('.product-card:nth-child(1) img').src = 'https://via.placeholder.com/280x200/003366/FFFFFF?text=Notebook+X10';
        document.querySelector('.product-card:nth-child(2) img').src = 'https://via.placeholder.com/280x200/007bff/FFFFFF?text=Smartphone+Pro';
        document.querySelector('.product-card:nth-child(3) img').src = 'https://via.placeholder.com/280x200/28a745/FFFFFF?text=Headset+Gamer';
        document.querySelector('.product-card:nth-child(4) img').src = 'https://via.placeholder.com/280x200/d9534f/FFFFFF?text=Smartwatch+V3';
    </script>

</body>

</html>