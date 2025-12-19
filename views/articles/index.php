<div class="shop-page">
    <div class="video-container">
        <video id="video_bg" class="video-player" autoplay disableremoteplayback muted loop>
            <source src="<?= BASE_DIR ?>/staticfiles/medias/image_fond_flip.webm" type="video/webm">
        </video>
        <h1 class="video-overlay h1-lst_articles">Liste des <br> Templates</h1>
    </div>

    <div class="shop-wrapper">
        <div class="shop-container">
            <button class="btn-open-filters" id="btnOpenFilters">
                <i class="fas fa-filter"></i> Filtres
            </button>

            <div class="filters-panel" id="filtersPanel">
                <div class="filters-header">
                    <h3><i class="fas fa-filter"></i> Filtres</h3>
                    <button class="btn-close-filters" id="btnCloseFilters">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="filters-content">
                    <div class="filter-group">
                        <h4 class="filter-title">Logiciels</h4>
                        <div class="filter-options">
                            <label class="filter-option">
                                <input type="radio" name="categorie" value="" checked>
                                <span class="filter-label">Tous</span>
                            </label>
                            <?php foreach($categories as $categorie): ?>
                                <label class="filter-option">
                                    <input type="radio" name="categorie" value="<?= $categorie['id'] ?>">
                                    <span class="filter-label"><?= $categorie['nom'] ?></span>
                                </label>
                            <?php endforeach ?>
                        </div>
                    </div>

                    <div class="filter-group">
                        <h4 class="filter-title">Types</h4>
                        <div class="filter-options">
                            <label class="filter-option">
                                <input type="radio" name="type" value="" checked>
                                <span class="filter-label">Tous</span>
                            </label>
                            <label class="filter-option">
                                <input type="radio" name="type" value="lut">
                                <span class="filter-label">LUTs</span>
                            </label>
                            <label class="filter-option">
                                <input type="radio" name="type" value="transition">
                                <span class="filter-label">Transitions</span>
                            </label>
                            <label class="filter-option">
                                <input type="radio" name="type" value="title">
                                <span class="filter-label">Titres</span>
                            </label>
                            <label class="filter-option">
                                <input type="radio" name="type" value="motion-graphic">
                                <span class="filter-label">Motion Graphics</span>
                            </label>
                            <label class="filter-option">
                                <input type="radio" name="type" value="logo">
                                <span class="filter-label">Logos</span>
                            </label>
                        </div>
                    </div>

                    <button class="btn-reset-filters" id="btnResetFilters">
                        <i class="fas fa-undo"></i> Réinitialiser les filtres
                    </button>
                </div>
            </div>

            <div class="filters-overlay" id="filtersOverlay"></div>

            <div class="shop-content">
                <div class="active-filters-bar">
                    <span class="results-count" id="resultsCount"><?= count($articles) ?> résultat<?= count($articles) > 1 ? 's' : '' ?></span>
                    <div class="active-filters" id="activeFilters"></div>
                </div>

                <div id="list-of-article" class="articles-grid">
                    <?php if (!empty($articles)): ?>
                        <?php foreach($articles as $article): ?>
                            <div class="article-card">
                                <a href="<?= BASE_DIR ?>/articles/details/<?= $article['slug'] ?>">
                                    <div class="card-image">
                                        <img src="<?= BASE_DIR ?>/<?= $article['images'] ?>" alt="<?= $article['nom'] ?>">
                                    </div>
                                    <div class="card-content">
                                        <h5 class="card-title"><?= $article['nom'] ?></h5>
                                        <p class="card-desc">
                                            <?php
                                            $maxLength = 60;
                                            if (strlen($article['content']) > $maxLength) {
                                                $lastSpace = strrpos(substr($article['content'], 0, $maxLength), ' ');
                                                $truncatedString = substr($article['content'], 0, $lastSpace);
                                                echo $truncatedString . '...';
                                            } else {
                                                echo $article['content'];
                                            }
                                            ?>
                                        </p>
                                        <div class="card-footer-custom">
                                            <a href="<?= BASE_DIR ?>/categories/boutique/<?= $article['idCat'] ?>" class="card-category"><?= $article['categorie'] ?></a>
                                            <span class="card-price"><?= $article['prix'] ?>,00 €</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach ?>
                    <?php else: ?>
                        <div class="no-results">
                            <i class="fas fa-search fa-3x"></i>
                            <h5>Aucun produit trouvé</h5>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const BASE_DIR = '<?= BASE_DIR ?>';
const filtersPanel = document.getElementById('filtersPanel');
const filtersOverlay = document.getElementById('filtersOverlay');
const btnOpenFilters = document.getElementById('btnOpenFilters');
const btnCloseFilters = document.getElementById('btnCloseFilters');
const btnResetFilters = document.getElementById('btnResetFilters');
const activeFiltersContainer = document.getElementById('activeFilters');
const resultsCount = document.getElementById('resultsCount');

btnOpenFilters.addEventListener('click', () => {
    filtersPanel.classList.add('open');
    filtersOverlay.classList.add('open');
    document.body.style.overflow = 'hidden';
});

function closeFilters() {
    filtersPanel.classList.remove('open');
    filtersOverlay.classList.remove('open');
    document.body.style.overflow = '';
}

btnCloseFilters.addEventListener('click', closeFilters);
filtersOverlay.addEventListener('click', closeFilters);

document.querySelectorAll('input[name="categorie"], input[name="type"]').forEach(input => {
    input.addEventListener('change', filtrerArticles);
});

btnResetFilters.addEventListener('click', () => {
    document.querySelector('input[name="categorie"][value=""]').checked = true;
    document.querySelector('input[name="type"][value=""]').checked = true;
    filtrerArticles();
});

function filtrerArticles() {
    const categorie = document.querySelector('input[name="categorie"]:checked').value;
    const type = document.querySelector('input[name="type"]:checked').value;
    const container = document.getElementById('list-of-article');

    container.innerHTML = '<div class="loader-container"><div class="loader"></div></div>';
    updateActiveFilters(categorie, type);

    $.ajax({
        url: BASE_DIR + '/articles/ajaxFiltre',
        type: 'POST',
        data: { categorie: categorie, type: type },
        success: function(response) {
            container.innerHTML = response;
            const cards = container.querySelectorAll('.article-card');
            resultsCount.textContent = cards.length + ' résultat' + (cards.length > 1 ? 's' : '');
        },
        error: function() {
            container.innerHTML = '<div class="no-results"><i class="fas fa-exclamation-circle fa-3x"></i><h5>Erreur lors du chargement</h5></div>';
        }
    });
}

function updateActiveFilters(categorie, type) {
    let html = '';
    if (categorie) {
        const catLabel = document.querySelector(`input[name="categorie"][value="${categorie}"]`).parentElement.querySelector('.filter-label').textContent.trim();
        html += `<span class="active-filter-tag">${catLabel} <i class="fas fa-times" onclick="clearFilter('categorie')"></i></span>`;
    }
    if (type) {
        const typeLabel = document.querySelector(`input[name="type"][value="${type}"]`).parentElement.querySelector('.filter-label').textContent.trim();
        html += `<span class="active-filter-tag">${typeLabel} <i class="fas fa-times" onclick="clearFilter('type')"></i></span>`;
    }
    activeFiltersContainer.innerHTML = html;
}

function clearFilter(filterName) {
    document.querySelector(`input[name="${filterName}"][value=""]`).checked = true;
    filtrerArticles();
}
</script>