<?php
    require 'includes/config.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Livraria Mente Nutrida - Onde o conhecimento ganha vida." />
    <meta name="keywords" content="Livros, Livraria, Mente Nutrida, Moçambique, Leitura" />
    <meta name="author" content="Mente Nutrida" />

    <!-- Open Graph -->
    <meta property="og:title" content="Mente Nutrida - Livraria" />
    <meta property="og:description" content="Descubra livros que transformam mentes." />
    <meta property="og:type" content="website" />
    <meta property="og:image" content="assets/img/cover.jpg" />

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet" />

    <!-- CSS -->
    <link rel="stylesheet" href="css/base.css" />
    <link rel="stylesheet" href="css/layout.css" />
    <link rel="stylesheet" href="css/components.css" />
    <link rel="stylesheet" href="css/pages.css" />

    <title>Mente Nutrida - Livraria</title>
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <main>
        <section class="hero" id="home">
            <div class="container">
                <h1>Nutre a Sua Mente com Livros Atemporais</h1>
                <p>Dos clássicos atemporais aos lançamentos mais recentes, temos livros para todas as idades e gostos.
                    Explore a nossa Loja, aproveite as promoções e mergulhe em novas histórias hoje mesmo. A sua próxima
                    leitura está à sua espera.</p>

                <div class="btn">Comprar Agora <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z">
                        </path>
                    </svg></div>
            </div>
        </section>

        <section class="destaques" id="loja">
            <div class="container">
                <div class="destaques-grid">

                    <!-- Card 1 - Auto Ajuda -->
                    <div class="destaque-card" style="background-image: url('assets/img/background/asset 46.jpeg');">
                        <div class="card-overlay"></div>
                        <div class="card-content">
                            <h5>Livros de Auto Ajuda</h5>
                            <p>Encontre inspiração e estratégias para superar desafios e alcançar os seus sonhos.</p>
                            <button class="btn-card">Comprar Agora</button>
                        </div>
                    </div>

                    <!-- Card 2 - Negócios / Ficção Científica (usa a imagem que tens) -->
                    <div class="destaque-card" style="background-image: url('assets/img/background/asset 47.jpeg');">
                        <div class="card-overlay"></div>
                        <div class="card-content">
                            <h5>Livros de Negócios</h5>
                            <p>Aprenda sobre liderança, gestão e empreendedorismo para alcançar o sucesso.</p>
                            <button class="btn-card">Comprar Agora</button>
                        </div>
                    </div>

                    <!-- Card 3 - Romance -->
                    <div class="destaque-card" style="background-image: url('assets/img/background/asset 48.webp');">
                        <div class="card-overlay"></div>
                        <div class="card-content">
                            <h5>Livros de Romance</h5>
                            <p>Paixão, emoção e finais felizes à sua espera. Deixe-se encantar!</p>
                            <button class="btn-card">Comprar Agora</button>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ========== SECÇÃO PROMOÇÕES ========== -->
        <section class="promocoes" id="promocoes">
            <div class="container">
                <div class="section-header">
                    <h2>LIVROS EM PROMOÇÃO</h2>
                    <p>
                        Leve para casa histórias inesquecíveis com os nossos livros em promoção! Na Livraria Mente
                        Nutrida,
                        temos descontos imperdíveis em obras para todas as idades e preferências. Aproveite já e
                        deixe-se
                        inspirar pela magia da leitura a preços únicos!
                    </p>
                </div>

                <div class="promocoes-grid">

                    <!-- Livro 1 -->
                    <div class="promo-card">
                        <div class="badge">Promoção!</div>
                        <div class="book-img" style="background-image: url('assets/img/produto/asset 1.jpeg');"></div>
                        <div class="book-info">
                            <h4>Como Fazer Amigos e Influenciar Pessoas</h4>
                            <p class="author">Dale Carnegie</p>
                            <div class="price">
                                <span class="old">2500,00MT</span>
                                <span class="new">2460,00MT</span>
                            </div>
                            <form action="php/adicionar_carrinho.php" method="POST" style="margin:0;">
                                <input type="hidden" name="produto_id" value="livro-dale-carnegie-amigos">
                                <input type="hidden" name="nome" value="Como Fazer Amigos e Influenciar Pessoas">
                                <input type="hidden" name="preco" value="2460.00">
                                <input type="hidden" name="quantidade" value="1">
                                <button type="submit" class="btn-add">Adicionar</button>
                            </form>
                        </div>
                    </div>

                    <!-- Livro 2 -->
                    <div class="promo-card">
                        <div class="badge">Promoção!</div>
                        <div class="book-img" style="background-image: url('assets/img/produto/asset 2.jpeg');"></div>
                        <div class="book-info">
                            <h4>As Armas da Persuasão</h4>
                            <p class="author">Robert B. Cialdini</p>
                            <div class="price">
                                <span class="old">2400,00MT</span>
                                <span class="new">2200,00MT</span>
                            </div>
                            <form action="php/adicionar_carrinho.php" method="POST" style="margin:0;">
                                <input type="hidden" name="produto_id" value="livro-robert-cialdini-persuasao">
                                <input type="hidden" name="nome" value="As Armas da Persuasão">
                                <input type="hidden" name="preco" value="2200.00">
                                <input type="hidden" name="quantidade" value="1">
                                <button type="submit" class="btn-add">Adicionar</button>
                            </form>
                        </div>
                    </div>

                    <!-- Livro 3 -->
                    <div class="promo-card">
                        <div class="badge">Promoção!</div>
                        <div class="book-img" style="background-image: url('assets/img/produto/asset 3.jpeg');"></div>
                        <div class="book-info">
                            <h4>Pai Rico, Pai Pobre</h4>
                            <p class="author">Robert T. Kiyosaki</p>
                            <div class="price">
                                <span class="old">2100,00MT</span>
                                <span class="new">2000,00MT</span>
                            </div>
                            <form action="php/adicionar_carrinho.php" method="POST" style="margin:0;">
                                <input type="hidden" name="produto_id" value="livro-robert-kiyosaki-pai-rico">
                                <input type="hidden" name="nome" value="Pai Rico, Pai Pobre">
                                <input type="hidden" name="preco" value="2000.00">
                                <input type="hidden" name="quantidade" value="1">
                                <button type="submit" class="btn-add">Adicionar</button>
                            </form>
                        </div>
                    </div>

                    <!-- Livro 4 -->
                    <div class="promo-card">
                        <div class="badge">Promoção!</div>
                        <div class="book-img" style="background-image: url('assets/img/produto/asset 4.jpeg');"></div>
                        <div class="book-info">
                            <h4>A Bíblia de Vendas</h4>
                            <p class="author">Jeffrey Gitomer</p>
                            <div class="price">
                                <span class="old">3500,00MT</span>
                                <span class="new">3000,00MT</span>
                            </div>
                            <form action="php/adicionar_carrinho.php" method="POST" style="margin:0;">
                                <input type="hidden" name="produto_id" value="livro-jeffrey-gitomer-biblia-vendas">
                                <input type="hidden" name="nome" value="A Bíblia de Vendas">
                                <input type="hidden" name="preco" value="3000.00">
                                <input type="hidden" name="quantidade" value="1">
                                <button type="submit" class="btn-add">Adicionar</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- SECÇÃO CTA ULTRA-COMPACTA -->
        <section class="cta-mini" id="cta">
            <div class="cta-bg"></div>

            <div class="container">
                <div class="cta-grid">
                    <div class="cta-text">
                        <h2>ABRA PORTAS PARA<br><span>NOVOS HORIZONTES</span></h2>
                        <p>
                            Descubra mundos incríveis através da leitura! Na Livraria Mente Nutrida, cada livro é uma
                            porta para novas culturas, emoções e ideias. Encontre a sua próxima história favorita e
                            explore sem limites!
                        </p>
                        <a href="tel:+258879500324" class="btn-cta">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="currentColor">
                                <path
                                    d="M9.36556 10.6821C10.302 12.3288 11.6712 13.698 13.3179 14.6344L14.2024 13.3961C14.4965 12.9845 15.0516 12.8573 15.4956 13.0998C16.9024 13.8683 18.4571 14.3353 20.0789 14.4637C20.599 14.5049 21 14.9389 21 15.4606V19.9234C21 20.4361 20.6122 20.8657 20.1022 20.9181C19.5723 20.9726 19.0377 21 18.5 21C9.93959 21 3 14.0604 3 5.5C3 4.96227 3.02742 4.42771 3.08189 3.89776C3.1343 3.38775 3.56394 3 4.07665 3H8.53942C9.0611 3 9.49513 3.40104 9.5363 3.92109C9.66467 5.54288 10.1317 7.09764 10.9002 8.50444C11.1427 8.9484 11.0155 9.50354 10.6039 9.79757L9.36556 10.6821ZM6.84425 10.0252L8.7442 8.66809C8.20547 7.50514 7.83628 6.27183 7.64727 5H5.00907C5.00303 5.16632 5 5.333 5 5.5C5 12.9558 11.0442 19 18.5 19C18.667 19 18.8337 18.997 19 18.9909V16.3527C17.7282 16.1637 16.4949 15.7945 15.3319 15.2558L13.9748 17.1558C13.4258 16.9425 12.8956 16.6915 12.3874 16.4061L12.3293 16.373C10.3697 15.2587 8.74134 13.6303 7.627 11.6707L7.59394 11.6126C7.30849 11.1044 7.05754 10.5742 6.84425 10.0252Z" />
                            </svg>
                            Fale Connosco
                        </a>
                    </div>

                    <div class="cta-image">
                        <img src="assets/img/background/livro.png" alt="Livros" class="books">
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== AS NOSSAS NOVIDADES ========== -->
        <section class="novidades" id="novidades">
            <div class="container">
                <div class="section-title">
                    <h2>AS NOSSAS NOVIDADES</h2>
                    <a href="#loja" class="btn-view-all">Ver Todos →</a>
                </div>

                <div class="novidades-grid">
                    <!-- Livro 1 -->
                    <div class="book-card">
                        <div class="book-img">
                            <img src="assets/img/produto/asset 6.jpeg" alt="A Coragem de Ser Imperfeito">
                        </div>
                        <div class="book-info">
                            <h4>A Coragem de Ser Imperfeito</h4>
                            <p class="author">Brené Brown</p>
                            <div class="price">5.000,00MT</div>
                            <form action="php/adicionar_carrinho.php" method="POST" style="margin:0;">
                                <input type="hidden" name="produto_id" value="livro-brene-brown-coragem">
                                <input type="hidden" name="nome" value="A Coragem de Ser Imperfeito">
                                <input type="hidden" name="preco" value="5000.00">
                                <input type="hidden" name="quantidade" value="1">
                                <button type="submit" class="btn-add">Adicionar</button>
                            </form>
                        </div>
                    </div>

                    <!-- Livro 2 - Em promoção -->
                    <div class="book-card promo">
                        <div class="badge">Promoção!</div>
                        <div class="book-img">
                            <img src="assets/img/produto/asset 1.jpeg" alt="Como Fazer Amigos">
                        </div>
                        <div class="book-info">
                            <h4>Como Fazer Amigos e Influenciar Pessoas</h4>
                            <p class="author">Dale Carnegie</p>
                            <div class="price">
                                <span class="old">2.500,00MT</span>
                                <span class="new">2.460,00MT</span>
                            </div>
                            <form action="php/adicionar_carrinho.php" method="POST" style="margin:0;">
                                <input type="hidden" name="produto_id" value="livro-dale-carnegie-amigos">
                                <input type="hidden" name="nome" value="Como Fazer Amigos e Influenciar Pessoas">
                                <input type="hidden" name="preco" value="2460.00">
                                <input type="hidden" name="quantidade" value="1">
                                <button type="submit" class="btn-add">Adicionar</button>
                            </form>
                        </div>
                    </div>

                    <!-- Livro 3 -->
                    <div class="book-card">
                        <div class="book-img">
                            <img src="assets/img/produto/asset 7.jpeg" alt="Pai Rico Pai Pobre">
                        </div>
                        <div class="book-info">
                            <h4>Pai Rico, Pai Pobre</h4>
                            <p class="author">Robert T. Kiyosaki</p>
                            <div class="price">2.500,00MT</div>
                            <form action="php/adicionar_carrinho.php" method="POST" style="margin:0;">
                                <input type="hidden" name="produto_id" value="livro-robert-kiyosaki-pai-rico">
                                <input type="hidden" name="nome" value="Pai Rico, Pai Pobre">
                                <input type="hidden" name="preco" value="2500.00">
                                <input type="hidden" name="quantidade" value="1">
                                <button type="submit" class="btn-add">Adicionar</button>
                            </form>
                        </div>
                    </div>

                    <!-- Livro 4 -->
                    <div class="book-card">
                        <div class="book-img">
                            <img src="assets/img/produto/asset 8.jpeg" alt="A Metamorfose">
                        </div>
                        <div class="book-info">
                            <h4>A Metamorfose</h4>
                            <p class="author">Franz Kafka</p>
                            <div class="price">1.500,00MT</div>
                            <form action="php/adicionar_carrinho.php" method="POST" style="margin:0;">
                                <input type="hidden" name="produto_id" value="livro-franz-kafka-metamorfose">
                                <input type="hidden" name="nome" value="A Metamorfose">
                                <input type="hidden" name="preco" value="1500.00">
                                <input type="hidden" name="quantidade" value="1">
                                <button type="submit" class="btn-add">Adicionar</button>
                            </form>
                        </div>
                    </div>

                    <!-- Livro 5 -->
                    <div class="book-card">
                        <div class="book-img">
                            <img src="assets/img/produto/asset 9.jpeg" alt="O Poder da Autorresponsabilidade">
                        </div>
                        <div class="book-info">
                            <h4>O Poder da Autorresponsabilidade</h4>
                            <p class="author">Paulo Vieira</p>
                            <div class="price">1.000,00MT</div>
                            <form action="php/adicionar_carrinho.php" method="POST" style="margin:0;">
                                <input type="hidden" name="produto_id" value="livro-paulo-vieira-autorresponsabilidade">
                                <input type="hidden" name="nome" value="O Poder da Autorresponsabilidade">
                                <input type="hidden" name="preco" value="1000.00">
                                <input type="hidden" name="quantidade" value="1">
                                <button type="submit" class="btn-add">Adicionar</button>
                            </form>
                        </div>
                    </div>

                    <!-- Livro 6 -->
                    <div class="book-card">
                        <div class="book-img">
                            <img src="assets/img/produto/asset 7.jpeg" alt="Pai Rico Pai Pobre">
                        </div>
                        <div class="book-info">
                            <h4>Pai Rico, Pai Pobre (Edição Especial)</h4>
                            <p class="author">Robert T. Kiyosaki</p>
                            <div class="price">2.800,00MT</div>
                            <form action="php/adicionar_carrinho.php" method="POST" style="margin:0;">
                                <input type="hidden" name="produto_id" value="livro-robert-kiyosaki-pai-rico-especial">
                                <input type="hidden" name="nome" value="Pai Rico, Pai Pobre (Edição Especial)">
                                <input type="hidden" name="preco" value="2800.00">
                                <input type="hidden" name="quantidade" value="1">
                                <button type="submit" class="btn-add">Adicionar</button>
                            </form>
                        </div>
                    </div>

                    <!-- Livro 7 -->
                    <div class="book-card">
                        <div class="book-img">
                            <img src="assets/img/produto/asset 10.jpeg" alt="Hábitos Atômicos">
                        </div>
                        <div class="book-info">
                            <h4>Hábitos Atômicos</h4>
                            <p class="author">James Clear</p>
                            <div class="price">2.200,00MT</div>
                            <form action="php/adicionar_carrinho.php" method="POST" style="margin:0;">
                                <input type="hidden" name="produto_id" value="livro-james-clear-habitos">
                                <input type="hidden" name="nome" value="Hábitos Atômicos">
                                <input type="hidden" name="preco" value="2200.00">
                                <input type="hidden" name="quantidade" value="1">
                                <button type="submit" class="btn-add">Adicionar</button>
                            </form>
                        </div>
                    </div>

                    <!-- Livro 8 -->
                    <div class="book-card">
                        <div class="book-img">
                            <img src="assets/img/produto/asset 11.jpeg" alt="O Poder do Agora">
                        </div>
                        <div class="book-info">
                            <h4>O Poder do Agora</h4>
                            <p class="author">Eckhart Tolle</p>
                            <div class="price">1.800,00MT</div>
                            <form action="php/adicionar_carrinho.php" method="POST" style="margin:0;">
                                <input type="hidden" name="produto_id" value="livro-eckhart-tolle-agora">
                                <input type="hidden" name="nome" value="O Poder do Agora">
                                <input type="hidden" name="preco" value="1800.00">
                                <input type="hidden" name="quantidade" value="1">
                                <button type="submit" class="btn-add">Adicionar</button>
                            </form>
                        </div>
                    </div>

                    <!-- Livro 9 -->
                    <div class="book-card">
                        <div class="book-img">
                            <img src="assets/img/produto/asset 12.jpeg" alt="Mindset">
                        </div>
                        <div class="book-info">
                            <h4>Mindset: A Nova Psicologia do Sucesso</h4>
                            <p class="author">Carol Dweck</p>
                            <div class="price">2.100,00MT</div>
                            <form action="php/adicionar_carrinho.php" method="POST" style="margin:0;">
                                <input type="hidden" name="produto_id" value="livro-carol-dweck-mindset">
                                <input type="hidden" name="nome" value="Mindset: A Nova Psicologia do Sucesso">
                                <input type="hidden" name="preco" value="2100.00">
                                <input type="hidden" name="quantidade" value="1">
                                <button type="submit" class="btn-add">Adicionar</button>
                            </form>
                        </div>
                    </div>

                    <!-- Livro 10 -->
                    <div class="book-card">
                        <div class="book-img">
                            <img src="assets/img/produto/asset 1.jpeg" alt="Como Fazer Amigos">
                        </div>
                        <div class="book-info">
                            <h4>Como Fazer Amigos (Edição de Bolso)</h4>
                            <p class="author">Dale Carnegie</p>
                            <div class="price">1.200,00MT</div>
                            <form action="php/adicionar_carrinho.php" method="POST" style="margin:0;">
                                <input type="hidden" name="produto_id" value="livro-dale-carnegie-amigos-bolso">
                                <input type="hidden" name="nome" value="Como Fazer Amigos (Edição de Bolso)">
                                <input type="hidden" name="preco" value="1200.00">
                                <input type="hidden" name="quantidade" value="1">
                                <button type="submit" class="btn-add">Adicionar</button>
                            </form>
                        </div>
                    </div>

                    <!-- Livro 11 -->
                    <div class="book-card">
                        <div class="book-img">
                            <img src="assets/img/produto/asset 13.jpeg" alt="O Homem em Busca de Sentido">
                        </div>
                        <div class="book-info">
                            <h4>O Homem em Busca de Sentido</h4>
                            <p class="author">Viktor Frankl</p>
                            <div class="price">1.600,00MT</div>
                            <form action="php/adicionar_carrinho.php" method="POST" style="margin:0;">
                                <input type="hidden" name="produto_id" value="livro-viktor-frankl-sentido">
                                <input type="hidden" name="nome" value="O Homem em Busca de Sentido">
                                <input type="hidden" name="preco" value="1600.00">
                                <input type="hidden" name="quantidade" value="1">
                                <button type="submit" class="btn-add">Adicionar</button>
                            </form>
                        </div>
                    </div>

                    <!-- Livro 12 -->
                    <div class="book-card">
                        <div class="book-img">
                            <img src="assets/img/produto/asset 14.jpeg" alt="Sapiens">
                        </div>
                        <div class="book-info">
                            <h4>Sapiens: Uma Breve História da Humanidade</h4>
                            <p class="author">Yuval Noah Harari</p>
                            <div class="price">3.200,00MT</div>
                            <form action="php/adicionar_carrinho.php" method="POST" style="margin:0;">
                                <input type="hidden" name="produto_id" value="livro-yuval-harari-sapiens">
                                <input type="hidden" name="nome" value="Sapiens: Uma Breve História da Humanidade">
                                <input type="hidden" name="preco" value="3200.00">
                                <input type="hidden" name="quantidade" value="1">
                                <button type="submit" class="btn-add">Adicionar</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ========== SECÇÃO WHATSAPP + CENTRO DE AJUDA ========== -->
        <section class="support-section">
            <div class="container">
                <div class="support-grid">

                    <!-- Bloco 1 – WhatsApp Grupo -->
                    <div class="support-card whatsapp">
                        <div class="card-bg"></div>
                        <div class="card-content">
                            <h3>JUNTE-SE AO NOSSO WHATSAPP E RECEBA DESCONTOS EXCLUSIVOS!</h3>
                            <p>
                                Quer descontos incríveis na Livraria Mente Nutrida? Entre no nosso grupo de WhatsApp
                                e receba ofertas exclusivas! Além disso, partilhamos recomendações e novidades para
                                nutrir a sua mente.
                            </p>
                            <a href="https://wa.me/258879500324" target="_blank" class="btn-whatsapp">
                                Entrar no Grupo
                            </a>
                        </div>
                    </div>

                    <!-- Bloco 2 – Centro de Ajuda -->
                    <div class="support-card help">
                        <div class="card-bg"></div>
                        <div class="card-content">
                            <h3>CENTRO DE AJUDA – ESTAMOS AQUI PARA SI</h3>
                            <p>
                                Tem dúvidas sobre a sua compra ou precisa de ajuda para encontrar o livro adequado?
                                A equipa da Livraria Mente Nutrida está pronta para o apoiar! Contacte-nos por WhatsApp,
                                receba assistência personalizada.
                            </p>
                            <a href="https://wa.me/258879500324" target="_blank" class="btn-help">
                                Fale Connosco
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ========== SECÇÃO TESTEMUNHOS ========== -->
        <section class="testimonials">
            <div class="container">
                <div class="section-header">
                    <p class="subtitle">Testemunhos</p>
                    <h2>O QUE OS NOSSOS LEITORES DIZEM?</h2>
                </div>

                <div class="testimonials-grid">
                    <!-- Testemunho 1 -->
                    <div class="testimonial-card">
                        <div class="quote-icon">“</div>
                        <p class="quote">
                            Descobri verdadeiros tesouros literários nesta livraria! Os romances que comprei tocaram-me
                            o coração. Recomendo a todos os amantes de leitura!
                        </p>
                        <div class="author">
                            <strong>Apolinário Monjane</strong><br>
                            <span>Leitor</span>
                        </div>
                    </div>

                    <!-- Testemunho 2 -->
                    <div class="testimonial-card">
                        <div class="quote-icon">“</div>
                        <p class="quote">
                            O livro que nos ensina a deixarmos tudo no passado, para acreditar e recomeçar…
                            Recomendo…kkk— É assim que começa
                        </p>
                        <div class="author">
                            <strong>Merry Daniel</strong><br>
                            <span>Leitora</span>
                        </div>
                    </div>

                    <!-- Testemunho 3 -->
                    <div class="testimonial-card">
                        <div class="quote-icon">“</div>
                        <p class="quote">
                            Os livros infantis que comprei para os meus filhos são fantásticos! A Livraria Mente Nutrida
                            tem uma seleção incrível e o atendimento é cinco estrelas.
                        </p>
                        <div class="author">
                            <strong>António Miranda Alfredo</strong><br>
                            <span>Leitor</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== SECÇÃO VANTAGENS / GARANTIAS ========== -->
        <section class="advantages">
            <div class="container">
                <div class="advantages-grid">

                    <!-- Item 1 – Entregas -->
                    <div class="adv-item">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24"
                                fill="currentColor">
                                <path
                                    d="M17 8H20L23 12.0557V18H20.9646C20.7219 19.6961 19.2632 21 17.5 21C15.7368 21 14.2781 19.6961 14.0354 18H8.96456C8.72194 19.6961 7.26324 21 5.5 21C3.73676 21 2.27806 19.6961 2.03544 18H1V6C1 5.44772 1.44772 5 2 5H16C16.5523 5 17 5.44772 17 6V8ZM17 10V13H21V12.715L18.9917 10H17Z">
                                </path>
                            </svg>
                        </div>
                        <div class="text">
                            <h4>Entregas Garantidas</h4>
                            <p>Entregas Rápidas em Todo o País.</p>
                        </div>
                    </div>

                    <!-- Item 2 – Atendimento 24h -->
                    <div class="adv-item">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24"
                                fill="currentColor">
                                <path
                                    d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z">
                                </path>
                            </svg>
                        </div>
                        <div class="text">
                            <h4>Atendimento 24h</h4>
                            <p>Apoio Dedicado a Qualquer Hora.</p>
                        </div>
                    </div>

                    <!-- Item 3 – Pagamento Seguro -->
                    <div class="adv-item">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24"
                                fill="currentColor">
                                <path
                                    d="M22.0049 9.99979V19.9998C22.0049 20.5521 21.5572 20.9998 21.0049 20.9998H3.00488C2.4526 20.9998 2.00488 20.5521 2.00488 19.9998V9.99979H22.0049ZM22.0049 7.99979H2.00488V3.99979C2.00488 3.4475 2.4526 2.99979 3.00488 2.99979H21.0049C21.5572 2.99979 22.0049 3.4475 22.0049 3.99979V7.99979ZM15.0049 15.9998V17.9998H19.0049V15.9998H15.0049Z">
                                </path>
                            </svg>
                        </div>
                        <div class="text">
                            <h4>Pagamento Seguro</h4>
                            <p>Compras Seguras e Simples.</p>
                        </div>
                    </div>

                    <!-- Item 4 – Encomenda Personalizada -->
                    <div class="adv-item">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24"
                                fill="currentColor">
                                <path
                                    d="M17.2847 10.6683L22.5 13.9909L17.248 17.3368L12 13.9934L6.75198 17.3368L1.5 13.9909L6.7152 10.6684L1.5 7.34587L6.75206 4L11.9999 7.34335L17.2481 4L22.5 7.34587L17.2847 10.6683ZM17.2112 10.6684L11.9999 7.3484L6.78869 10.6683L12 13.9883L17.2112 10.6684ZM6.78574 18.4456L12.0377 15.1L17.2898 18.4456L12.0377 21.7916L6.78574 18.4456Z">
                                </path>
                            </svg>
                        </div>
                        <div class="text">
                            <h4>Encomenda o livro</h4>
                            <p>Não encontrou o livro que procura? Encomenda Agora!</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>

    <!-- JavaScript -->
    <script src="js/menu.js"></script>
    <script src="js/main.js"></script>
    <script src="js/interacoes.js"></script>
</body>

</html>