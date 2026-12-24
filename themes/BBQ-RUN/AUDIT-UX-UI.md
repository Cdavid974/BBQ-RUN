# BBQ RUN — suivi UX/UI et catalogue

Audit du 24 décembre 2026. Ce document contient des propositions ; il ne remplace ni les textes publiés, ni les conditions commerciales, ni les données WooCommerce.

## Périmètre

Conserver le thème enfant Astra, les composants partagés, les variables CSS, les photographies et les filtres existants. Ne créer aucun produit, prix, engagement commercial ou commande. Aucune extension, aucun commit ni push.

## Catalogue : points à faire valider

| Constat | Vérification nécessaire |
| --- | --- |
| Les cartes d’accueil Hexagon 1000, Hexagon 800 et Super De Luxe encastrable ne correspondent à aucune fiche publiée actuelle. | Fournir leurs fiches exactes avant de remplacer les liens de catégorie. Ne pas les associer à un autre modèle. |
| Le produit 119 annonce un acier doux de série, mais ses variations ne proposent que le 3CR12 et l’inox 304. | Confirmer les matières réellement commandables et la signification du prix annoncé. |
| Le même produit annonce un support inclus, mais propose « Option support : OUI / NON ». | Préciser le contenu de chaque configuration. |
| Les titres des produits 119 et 136 contiennent « 800 », tandis que les tailles proposées sont 800, 1000 et 1200. | Confirmer si « 800 » désigne une famille ou une taille. |
| Les douze variations du produit 119 ont toutes le même prix. | Confirmer que cette tarification est volontaire ; l’égalité des prix n’est pas à elle seule une erreur. |
| Les variations du produit 136 sont proposées à 2 200 €, 2 450 € et 3 000 €. | Utiliser les API WooCommerce pour l’affichage, et non le prix brut stocké sur le parent. |
| Quinze accessoires publiés n’ont pas de prix. | Ne pas les afficher comme gratuits ; ne pas renseigner de montant sans source. |
| Certaines descriptions évoquent une installation intérieure. | Faire confirmer par le fabricant les conditions de ventilation, d’évacuation, de dégagement et de pose avant de reprendre cette affirmation dans la réassurance. |

## Propositions éditoriales — aucun texte publié modifié

La cuisson au feu de bois, le partage et le choix selon l’espace reviennent dans plusieurs sections. Leur présence est cohérente avec la marque ; c’est leur rôle dans la lecture qui peut être différencié.

| Section existante | Proposition de rôle |
| --- | --- |
| Hero | Donner une promesse courte et conduire au catalogue, sans détailler à nouveau toute l’histoire du braai. |
| Présentation du braai | Expliquer le principe de cuisson et ce qui distingue ce type d’équipement. |
| Gammes | Aider à comparer autoportant et encastrable à partir de critères concrets déjà vérifiés. |
| Notre histoire | Développer l’ancrage à La Réunion et les valeurs de BBQ RUN plutôt que répéter la présentation technique. |
| Accompagnement | Expliquer les étapes d’un projet et renvoyer aux modalités commerciales réelles. |
| Contact | Donner une prochaine action claire, sans répéter la promesse du hero. |

Pour les fiches produits, la description courte devrait à terme résumer les informations utiles à la décision et la description longue apporter le détail. Cette proposition n’autorise pas à réécrire les données existantes.

## Réassurance — proposition à valider

Conserver les trois blocs actuels de « Un accompagnement pour votre commande », avec les regroupements suivants :

1. **Choix et accompagnement personnalisé** : besoin, espace, dimensions et compatibilité. Ne pas promettre un délai de réponse ou une expertise particulière non confirmé.
2. **Livraison et installation** : expliquer comment connaître les zones, frais, délais et conditions. Ne pas annoncer une livraison gratuite, un délai fixe ou une installation incluse sans confirmation.
3. **Paiement et garantie** : décrire les moyens et le prestataire réellement disponibles, puis les garanties applicables et leur source. Ne pas ajouter de badge de paiement, de durée de garantie ou de promesse de couverture non vérifiés.

Informations encore nécessaires : zones desservies, frais et délais, nature de l’installation proposée, moyens de paiement et prestataire, conditions de retour et garantie, modalités de contact.

## Contrôles

Les contrôles syntaxiques, les réponses HTTP et les tests de prix ne constituent pas une certification WCAG ni une mesure complète des performances. Les résultats d’intégration sont consignés dans le compte rendu de livraison.

Points à vérifier visuellement et au clavier : reflow à 320/390/768/1024/1440 px, zoom, focus visible et non masqué, menu mobile, recherche, galerie, variations et quantités. Le carrousel automatique doit également être évalué au regard du mouvement réduit et de la possibilité de pause.

Les pages observées lors de l’audit contiennent environ 600 Ko de HTML avant compression. Il faut mesurer le transfert réel, le LCP et le chargement des ressources avant de conclure sur leur performance. Toute optimisation des photographies existantes doit conserver les originaux et leur apparence.

## Vérifications d’intégration réalisées

- Les pages accueil, boutique, produit et panier répondent en HTTP 200.
- Les filtres autoportant et encastrable, soumis avec les paramètres du formulaire existant, renvoient chacun le produit correspondant et conservent leur sélection.
- Six cas isolés vérifient les prix : simple, zéro, absent, variations au même prix, variations avec promotion et suffixe fiscal calculé sur le prix brut, et variation minimale indisponible lors du calcul du suffixe.
- Dans une session de test séparée, la variation Economaster 800 a été ajoutée au panier. La quantité est passée de 1 à 2 et le montant de 2 200 € à 4 400 €. Le checkout a été atteint sans soumettre de commande, puis le panier de test a été vidé.
- Le checkout de test affiche qu’aucun moyen de paiement n’est disponible. Les moyens de paiement et leurs éventuelles conditions doivent être configurés ou confirmés avant de présenter un achat en ligne pleinement opérationnel.
- Le panier de test affiche une méthode intitulée « Free shipping ». Cette observation ne confirme ni les zones couvertes ni les conditions commerciales de livraison gratuite ; ne pas en faire une promesse éditoriale.

Les mesures réelles de performance, les erreurs JavaScript à l’exécution et la conformité WCAG complète restent distinctes de ces tests HTTP et syntaxiques.
