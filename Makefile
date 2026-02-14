add:
	@bash -c '\
		read -p "Quel est le nom de la serie ? " title; \
		read -p "Quel est annee de production ? " year; \
		read -p "Indiquez une URL image de couverture : " cover; \
		read -p "Quel est le numero de saison ? " saison; \
		read -p "Quel slug choisissez-vous ? " slug; \
		read -p "Quel est age minimum de visionnage ? " min_age; \
		read -p "Copiez la liste des episodes : " episodes; \
		echo "→ Ajout de: $$title ($$year), saison $$saison"; \
		echo "→ Slug: $$slug, ege minimum: $$min_age"; \
		echo "→ Lancement de la commande..."; \
		node aggregator/index.js \
			db=back/database/viewcity.sqlite \
			title="$$title" \
			year="$$year" \
			cover="$$cover" \
			saison="$$saison" \
			slug="$$slug" \
			min_age="$$min_age" \
			episodes="$$episodes" '\
	cd back && vercel . --prod