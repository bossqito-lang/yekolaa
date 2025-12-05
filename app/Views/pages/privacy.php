<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="text-center mb-5">
                <h1 class="fw-bold mb-3">Politique de confidentialité</h1>
                <p class="text-muted">Dernière mise à jour : <?= date('F d, Y') ?></p>
            </div>

            <!-- Content -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    <div class="privacy-content">
                        <div class="alert alert-info mb-4">
                            <i class="fas fa-shield-alt me-2"></i>
                            <strong>Votre vie privée est importante pour nous</strong>
                        </div>

                        <p class="mb-4">Chez Yekolaa, nous nous engageons à protéger votre vie privée et à traiter vos données personnelles de manière transparente et sécurisée. Cette politique de confidentialité explique comment nous collectons, utilisons, partageons et protégeons vos informations personnelles lorsque vous utilisez notre plateforme d'apprentissage en ligne.</p>

                        <h2 class="h4 fw-bold mb-3">Table des matières</h2>
                        <ul>
                            <li><a href="#collecte">1. Informations que nous collectons</a></li>
                            <li><a href="#utilisation">2. Comment nous utilisons vos informations</a></li>
                            <li><a href="#partage">3. Partage de vos informations</a></li>
                            <li><a href="#securite">4. Sécurité de vos données</a></li>
                            <li><a href="#droits">5. Vos droits</a></li>
                            <li><a href="#cookies">6. Cookies et technologies similaires</a></li>
                            <li><a href="#enfants">7. Protection des enfants</a></li>
                            <li><a href="#international">8. Transferts internationaux</a></li>
                            <li><a href="#modifications">9. Modifications de cette politique</a></li>
                            <li><a href="#contact">10. Nous contacter</a></li>
                        </ul>

                        <h2 id="collecte" class="h4 fw-bold mb-3 mt-4">1. Informations que nous collectons</h2>
                        <p>Nous collectons différents types d'informations pour fournir et améliorer nos services :</p>
                        
                        <h3 class="h5 fw-bold mb-2">1.1 Informations que vous nous fournissez</h3>
                        <ul>
                            <li><strong>Informations de compte :</strong> nom, adresse e-mail, mot de passe, photo de profil</li>
                            <li><strong>Informations de profil :</strong> bio, compétences, expérience, localisation</li>
                            <li><strong>Informations de paiement :</strong> données de carte bancaire, informations de facturation</li>
                            <li><strong>Contenu créé :</strong> cours, leçons, commentaires, avis, questions</li>
                            <li><strong>Communications :</strong> messages avec les instructeurs et autres utilisateurs</li>
                        </ul>

                        <h3 class="h5 fw-bold mb-2">1.2 Informations collectées automatiquement</h3>
                        <ul>
                            <li><strong>Données d'utilisation :</strong> pages visitées, temps passé, cours suivis, progrès</li>
                            <li><strong>Informations techniques :</strong> adresse IP, type de navigateur, système d'exploitation</li>
                            <li><strong>Données de localisation :</strong> pays/région (si vous l'autorisez)</li>
                            <li><strong>Cookies et technologies similaires :</strong> pour améliorer votre expérience</li>
                        </ul>

                        <h2 id="utilisation" class="h4 fw-bold mb-3 mt-4">2. Comment nous utilisons vos informations</h2>
                        <p>Nous utilisons vos informations personnelles pour :</p>
                        <ul>
                            <li><strong>Fournir nos services :</strong> créer et gérer votre compte, traiter les paiements, fournir l'accès aux cours</li>
                            <li><strong>Personnaliser votre expérience :</strong> recommander des cours, adapter le contenu à vos préférences</li>
                            <li><strong>Améliorer nos services :</strong> analyser l'utilisation, identifier les problèmes, développer de nouvelles fonctionnalités</li>
                            <li><strong>Communiquer avec vous :</strong> notifications importantes, mises à jour, support client</li>
                            <li><strong>Assurer la sécurité :</strong> prévenir la fraude, protéger contre les abus, maintenir la sécurité de la plateforme</li>
                            <li><strong>Respecter les obligations légales :</strong> se conformer aux lois applicables et aux demandes gouvernementales</li>
                        </ul>

                        <h2 id="partage" class="h4 fw-bold mb-3 mt-4">3. Partage de vos informations</h2>
                        <p>Nous ne vendons, ne louons ni ne partageons vos informations personnelles avec des tiers, sauf dans les cas suivants :</p>
                        
                        <h3 class="h5 fw-bold mb-2">3.1 Avec votre consentement</h3>
                        <p>Nous pouvons partager vos informations si vous nous donnez votre consentement explicite.</p>

                        <h3 class="h5 fw-bold mb-2">3.2 Fournisseurs de services</h3>
                        <p>Nous travaillons avec des fournisseurs de services de confiance qui nous aident à :</p>
                        <ul>
                            <li>Traiter les paiements (Stripe, PayPal, etc.)</li>
                            <li>Héberger nos services (AWS, Google Cloud)</li>
                            <li>Analyser les données (Google Analytics)</li>
                            <li>Envoyer des e-mails (SendGrid, Mailchimp)</li>
                        </ul>

                        <h3 class="h5 fw-bold mb-2">3.3 Obligations légales</h3>
                        <p>Nous pouvons partager vos informations si la loi l'exige ou pour protéger nos droits, notre propriété ou notre sécurité.</p>

                        <h3 class="h5 fw-bold mb-2">3.4 Transfert d'entreprise</h3>
                        <p>En cas de fusion, acquisition ou vente d'actifs, vos informations peuvent être transférées dans le cadre de cette transaction.</p>

                        <h2 id="securite" class="h4 fw-bold mb-3 mt-4">4. Sécurité de vos données</h2>
                        <p>Nous mettons en place des mesures de sécurité appropriées pour protéger vos informations personnelles :</p>
                        <ul>
                            <li><strong>Chiffrement :</strong> Toutes les données sensibles sont chiffrées en transit et au repos</li>
                            <li><strong>Contrôles d'accès :</strong> Accès limité aux données personnelles aux employés autorisés</li>
                            <li><strong>Surveillance :</strong> Surveillance continue pour détecter les menaces de sécurité</li>
                            <li><strong>Formation :</strong> Formation régulière de nos employés sur la protection des données</li>
                            <li><strong>Audits :</strong> Audits de sécurité réguliers et tests de pénétration</li>
                        </ul>

                        <h2 id="droits" class="h4 fw-bold mb-3 mt-4">5. Vos droits</h2>
                        <p>Selon votre localisation, vous pouvez avoir les droits suivants concernant vos données personnelles :</p>
                        
                        <h3 class="h5 fw-bold mb-2">5.1 Droit d'accès</h3>
                        <p>Vous pouvez demander une copie des informations personnelles que nous détenons sur vous.</p>

                        <h3 class="h5 fw-bold mb-2">5.2 Droit de rectification</h3>
                        <p>Vous pouvez demander la correction d'informations inexactes ou incomplètes.</p>

                        <h3 class="h5 fw-bold mb-2">5.3 Droit à l'effacement</h3>
                        <p>Vous pouvez demander la suppression de vos informations personnelles dans certaines circonstances.</p>

                        <h3 class="h5 fw-bold mb-2">5.4 Droit à la portabilité</h3>
                        <p>Vous pouvez demander une copie de vos données dans un format structuré et lisible par machine.</p>

                        <h3 class="h5 fw-bold mb-2">5.5 Droit d'opposition</h3>
                        <p>Vous pouvez vous opposer au traitement de vos données dans certaines circonstances.</p>

                        <h3 class="h5 fw-bold mb-2">5.6 Retrait du consentement</h3>
                        <p>Si nous traitons vos données sur la base de votre consentement, vous pouvez le retirer à tout moment.</p>

                        <h2 id="cookies" class="h4 fw-bold mb-3 mt-4">6. Cookies et technologies similaires</h2>
                        <p>Nous utilisons des cookies et des technologies similaires pour :</p>
                        <ul>
                            <li><strong>Fonctionnalité :</strong> Maintenir votre session, mémoriser vos préférences</li>
                            <li><strong>Performance :</strong> Analyser l'utilisation du site, optimiser les performances</li>
                            <li><strong>Personnalisation :</strong> Adapter le contenu à vos intérêts</li>
                            <li><strong>Publicité :</strong> Afficher des publicités pertinentes (avec votre consentement)</li>
                        </ul>
                        <p>Vous pouvez contrôler l'utilisation des cookies via les paramètres de votre navigateur.</p>

                        <h2 id="enfants" class="h4 fw-bold mb-3 mt-4">7. Protection des enfants</h2>
                        <p>Nos services ne sont pas destinés aux enfants de moins de 13 ans. Nous ne collectons pas sciemment d'informations personnelles auprès d'enfants de moins de 13 ans. Si nous découvrons que nous avons collecté des informations d'un enfant de moins de 13 ans, nous les supprimerons immédiatement.</p>
                        <p>Pour les utilisateurs âgés de 13 à 18 ans, nous recommandons la supervision d'un parent ou d'un tuteur lors de l'utilisation de nos services.</p>

                        <h2 id="international" class="h4 fw-bold mb-3 mt-4">8. Transferts internationaux</h2>
                        <p>Vos informations peuvent être transférées et traitées dans des pays autres que votre pays de résidence. Nous nous assurons que ces transferts sont effectués conformément aux lois applicables et avec des garanties appropriées pour protéger vos données.</p>

                        <h2 id="modifications" class="h4 fw-bold mb-3 mt-4">9. Modifications de cette politique</h2>
                        <p>Nous pouvons mettre à jour cette politique de confidentialité de temps à autre. Nous vous informerons de tout changement important en :</p>
                        <ul>
                            <li>Publiant la nouvelle politique sur notre site web</li>
                            <li>Vous envoyant une notification par e-mail</li>
                            <li>Affichant un avis sur notre plateforme</li>
                        </ul>
                        <p>Nous vous encourageons à consulter régulièrement cette politique pour rester informé de nos pratiques.</p>

                        <h2 id="contact" class="h4 fw-bold mb-3 mt-4">10. Nous contacter</h2>
                        <p>Si vous avez des questions concernant cette politique de confidentialité ou nos pratiques de traitement des données, contactez-nous :</p>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="fw-bold">Par e-mail :</h5>
                                <p>privacy@yekolaa.com</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="fw-bold">Par courrier :</h5>
                                <p>Yekolaa<br>
                                Service Protection des données<br>
                                [Votre adresse]<br>
                                République Démocratique du Congo</p>
                            </div>
                        </div>

                        <div class="alert alert-success mt-4">
                            <i class="fas fa-lock me-2"></i>
                            <strong>Nous nous engageons à protéger votre vie privée et à être transparents sur nos pratiques de traitement des données.</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="text-center mt-4">
                <a href="<?= base_url() ?>" class="btn btn-primary me-2">
                    <i class="fas fa-home me-2"></i>Retour à l'accueil
                </a>
                <a href="<?= base_url('terms') ?>" class="btn btn-outline-primary">
                    <i class="fas fa-file-contract me-2"></i>Conditions d'utilisation
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.privacy-content h2 {
    color: var(--primary-color);
    border-bottom: 2px solid var(--light-border);
    padding-bottom: 0.5rem;
}

.privacy-content h3 {
    color: var(--primary-color);
    margin-top: 1.5rem;
}

.privacy-content ul {
    padding-left: 1.5rem;
}

.privacy-content li {
    margin-bottom: 0.5rem;
}

.privacy-content p {
    line-height: 1.6;
    margin-bottom: 1rem;
}

.privacy-content a {
    color: var(--primary-color);
    text-decoration: none;
}

.privacy-content a:hover {
    text-decoration: underline;
}

.privacy-content strong {
    color: var(--primary-color);
}

.card {
    border-radius: 1rem;
}

.alert {
    border-radius: 0.75rem;
}
</style>

<?= $this->endSection() ?> 