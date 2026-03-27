<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Jornal </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@700&family=Inter:wght@400&display=swap" rel="stylesheet">

    <style>
        /* Define a fonte padrão para o corpo do site (notícias) */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa; /* Um cinza bem clarinho estilo jornal */
        }

        /* Define a fonte elegante para os títulos das notícias */
        h1, h2, h3, .news-title {
            font-family: 'Lora', serif;
            font-weight: 700;
            color: #212529;
        }

        /* Dica extra: deixe o texto das notícias confortável para ler */
        p {
            line-height: 1.6;
            color: #495057;
        }

        .news-card {
    transition: all 0.3s ease;
    border-radius: 12px;
    overflow: hidden;
}

.news-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(123, 27, 56, 0.15) !important; /* Sombra sutil na cor do seu jornal */
}

.card-text {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;  
    overflow: hidden;
}


.btn-jornal {
        border: 1px solid #7b1b38;
        color: #7b1b38;
        font-family: 'Inter', sans-serif;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-jornal:hover, .btn-jornal.active {
        background-color: #7b1b38 !important;
        color: white !important;
        box-shadow: 0 4px 10px rgba(123, 27, 56, 0.2);
    }

    .category-bar {
        position: sticky; /* Opcional: faz a barra de categorias "grudar" no topo ao rolar */
        top: 0;
        z-index: 1020;
    }
    </style>

</head>
<body>

<nav class="navbar navbar-expand-lg" style="background-color: #7b1b38; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
  <div class="container"> <a class="navbar-brand text-white" href="#" style="font-family: 'Lora', serif; font-weight: 700; font-size: 1.5rem;">
      Jornal da Nat!
    </a>

    <button class="navbar-toggler border-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarText">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        </ul>
      
      <span class="navbar-text text-white-50" style="font-family: 'Inter', sans-serif; font-size: 0.9rem;">
        <i class="bi bi-globe"></i> Notícias mundiais em tempo real
      </span>
    </div>
  </div>
</nav>
    

<main>

<div class="container d-flex justify-content-center my-4">
    <form class="d-flex w-100" id="search-form" role="search" style="max-width: 600px;">
        
        <input id="search-input" class="form-control me-0 px-4" 
               type="search" 
               placeholder="Pesquisar notícias..." 
               aria-label="Search" 
               style="border-radius: 50px 0 0 50px; border-right: none; font-family: 'Inter', sans-serif;">
        
        <button class="btn btn-outline-light px-4" 
                type="submit" 
                style="border-radius: 0 50px 50px 0; background-color: #7b1b38; color: white; border: 1px solid #ced4da; border-left: none;">
            <i class="bi bi-search"></i> Buscar
        </button>
    </form>
</div>

<div class="category-bar bg-white shadow-sm py-3 mb-4 border-bottom">
    <div class="container d-flex justify-content-center flex-wrap gap-2">
        
        <button class="btn btn-jornal rounded-pill btn-sm px-3 active" data-category="general">
            <i class="bi bi-house-door me-1"></i> Início
        </button>
        
        <button class="btn btn-jornal rounded-pill btn-sm px-3" data-category="technology">
            <i class="bi bi-cpu me-1"></i> Tecnologia
        </button>
        
        <button class="btn btn-jornal rounded-pill btn-sm px-3" data-category="business">
            <i class="bi bi-graph-up-arrow me-1"></i> Negócios
        </button>
        
        <button class="btn btn-jornal rounded-pill btn-sm px-3" data-category="sports">
            <i class="bi bi-trophy me-1"></i> Esportes
        </button>
        
        <button class="btn btn-jornal rounded-pill btn-sm px-3" data-category="entertainment">
            <i class="bi bi-film me-1"></i> Entretenimento
        </button>
        
        <button class="btn btn-jornal rounded-pill btn-sm px-3" data-category="health">
            <i class="bi bi-heart-pulse me-1"></i> Saúde
        </button>
        
    </div>
</div>
    


<div class="container my-5">
    <div id="hero-highlight" class="mb-5"></div>

    <h3 class="my-4 news-title border-bottom pb-2">Outras Notícias</h3>
    
    <div class="row g-4" id="news-grid"></div>
</div>


</main>

<footer class="text-center py-4 mt-5" style="background-color: #f1f1f1; border-top: 1px solid #dee2e6;">
    <p class="mb-0" style="font-size: 0.9rem; color: #6c757d;">
        © 2026 Jornal da Nat - Desenvolvido com GNews API
    </p>
</footer>
<script>
const apiKey = '56d61a5792293f2a2e61b30c2d6c9742';

// 1. Função de Renderização do Destaque
function renderizarDestaque(article) {
    const heroContainer = document.getElementById('hero-highlight');
    if (!heroContainer) return;
    heroContainer.innerHTML = `
        <div class="row p-4 align-items-center rounded-3 border shadow-sm bg-white overflow-hidden">
            <div class="col-lg-7 p-3">
                <span class="badge rounded-pill mb-2" style="background-color: #7b1b38;">MANCHETE DO DIA</span>
                <h1 class="display-5 fw-bold news-title">${article.title}</h1>
                <p class="lead">${article.description}</p>
                <a href="${article.url}" target="_blank" class="btn btn-lg px-4 text-white" style="background-color: #7b1b38;">Ler reportagem completa</a>
            </div>
            <div class="col-lg-5 p-0">
                <img class="rounded shadow-lg w-100" src="${article.image}" alt="Imagem" style="max-height: 400px; object-fit: cover;">
            </div>
        </div>
    `;
}

// 2. Função de Renderização da Grade
function renderizarGrid(articles) {
    const gridContainer = document.getElementById('news-grid');
    gridContainer.innerHTML = articles.map(art => `
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm news-card">
                <img src="${art.image}" class="card-img-top" alt="..." style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title news-title">${art.title}</h5>
                    <p class="card-text">${art.description}</p>
                    <a href="${art.url}" target="_blank" class="stretched-link text-decoration-none text-muted">Ver mais</a>
                </div>
            </div>
        </div>
    `).join('');
}

// 3. Função Única para Buscar Notícias
async function buscarNoticias(url) {
    try {
        const response = await fetch(url);
        const data = await response.json();
        if (data.articles && data.articles.length > 0) {
            renderizarDestaque(data.articles[0]);
            renderizarGrid(data.articles.slice(1));
        }
    } catch (error) {
        console.error("Erro na API:", error);
    }
}

// 4. Eventos (Busca e Categorias)
document.getElementById('search-form').addEventListener('submit', (e) => {
    e.preventDefault();
    const termo = document.getElementById('search-input').value;
    if (termo.trim()) {
        buscarNoticias(`https://gnews.io/api/v4/search?q=${termo}&lang=pt&country=br&apikey=${apiKey}`);
    }
});

const botoesCategoria = document.querySelectorAll('.btn-jornal');
botoesCategoria.forEach(botao => {
    botao.addEventListener('click', () => {
        const categoria = botao.getAttribute('data-category');
        botoesCategoria.forEach(b => b.classList.remove('active'));
        botao.classList.add('active');
        buscarNoticias(`https://gnews.io/api/v4/top-headlines?category=${categoria}&lang=pt&country=br&apikey=${apiKey}`);
    });
});

// Carregamento inicial
window.onload = () => {
    buscarNoticias(`https://gnews.io/api/v4/top-headlines?category=general&lang=pt&country=br&apikey=${apiKey}`);
};
</script>
</body>
</html>