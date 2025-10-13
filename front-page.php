<?php get_header(); ?>

<main>
    <section id="hero-section" class="container my-5 pt-lg-4">
        <div class="row mt-lg-5 flex-column-reverse flex-lg-row align-lg-items-center">
            <div class="col-lg-7 pt-lg-5">
                <h1 class="fs-2 fw-bold">RAPPORT DE STAGE INTÉRACTIF</h1>
                <h2 class="fs-4 mb-3 pt-4" id="intro-title">Introduction :</h2>
                <p>
                    Ce rapport de stage interactif a pour but de décrire les activités pour lesquelles j'ai travaillé en
                    environnement professionnel, dans le cadre de mon stage de terminale.
                </p>
                <ul class="list-unstyled mb-4">
                    <li>
                        <i class="bi bi-mortarboard me-1 text-muted"></i><strong class="me-2">Étudiant :</strong><a target="_blank" rel="noopener noreferrer"
                            href="https://github.com/zergoxsix/" class="link">Lubin Froeliger<i
                                class="bi bi-box-arrow-up-right ms-1"></i></a>
                    </li>
                    <li>
                        <i class="bi bi-briefcase me-1 text-muted"></i><strong class="me-2">Entreprise :</strong><a
                            target="_blank" href="https://etienneleriche.com/" class="link"
                            rel="noopener noreferrer">Etienne Leriche ♕ Web Designer Freelance<i
                                class="bi bi-box-arrow-up-right ms-1"></i></a>
                    </li>
                    <li>
                        <i class="bi bi-calendar3 me-1 text-muted"></i><strong>Dates :</strong> Du 29 Septembre au 18
                        Octobre 2025
                    </li>
                </ul>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-primary">EN SAVOIR PLUS</button>
                    <button class="btn btn-outline-secondary">PORTFOLIO</button>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <div class="p-5 pb-lg-0 pe-lg-0 pt-lg-0 svg-wrapper">
                    <img src="<?= get_template_directory_uri() . '/assets/img/hero_lubin_purple.svg'; ?>" class="img-fluid" alt="Illustration de stage Lubin Froeliger">
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>