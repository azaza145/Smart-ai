# SmartRecruit / RecruteIA

SmartRecruit automates candidate pre-selection and ranking against job descriptions using **TF-IDF + Cosine Similarity**.

> **Documentation détaillée** : voir **[DOCUMENTATION.md](DOCUMENTATION.md)** pour l’enchaînement complet des fonctionnalités, les routes, la base de données, l’installation pas à pas et toutes les petites fonctionnalités (mot de passe oublié, démo, page d’accueil, etc.). The primary data source is a structured CSV dataset (5000 candidates); PDF CV upload is an optional second source.

## Tech stack

- **Frontend:** HTML, CSS, Bootstrap 5
- **Backend:** PHP 8.x (simple MVC, router, middleware)
- **Database:** MySQL 8
- **AI/Data:** Python 3.11, pandas, scikit-learn
- **PHP ↔ Python:** CLI calls; JSON + CSV exchange

## 🚀 Comment lancer le projet (Guide ultra-simple !)

Bonjour ! Voici les étapes super faciles, expliquées pas à pas (comme pour un enfant de 10 ans), pour démarrer l'application sur ton ordinateur sans te prendre la tête.

### Étape 1 : Allumer les moteurs (Docker)
Ouvre ton terminal (comme PowerShell sur Windows) dans le dossier de ton projet, et tape cette "formule magique" pour allumer le serveur et la base de données :
```bash
docker-compose up -d
```
*(Attends quelques petites secondes que le chargement se termine et que l'écran te dise "Started")*

### Étape 2 : Installer les pièces du moteur
Le projet a besoin de petits outils extérieurs pour fonctionner. Dis-lui de les télécharger en tapant ça :
```bash
docker-compose exec php composer install --no-interaction
```

### Étape 3 : Créer ton compte de Super Pilote (L'administrateur)
Pour pouvoir contrôler le site, il te faut un compte spécial. Génère-le grâce à cette commande :
```bash
docker-compose exec php php /var/www/html/scripts/seed_admin.php
```
Voici comment tu vas pouvoir te connecter maintenant :
👉 **Email Admin** : `admin@smartrecruit.local`
👉 **Mot de passe** : `Admin123!`

🔑 *(Note utile : Une fois les candidats importés à l'étape 5, si tu veux te connecter en tant que simple compte utilisateur, leur mot de passe par défaut est : **`password123`**)*

### Étape 4 : Ouvrir le site web et s'amuser !
Ouvre ton navigateur internet (Chrome, Edge ou Firefox) et tape exactement ça dans la barre d'adresse tout en haut :
👉 **http://localhost:8000**

*(Te voilà sur ton site ! Tu peux te connecter avec le compte Super Pilote de l'étape 3).*

### Étape 5 : Connecter toutes les données magiques 
Une fois connecté sur le site en administrateur :
1. Va dans le menu **Import CSV** et clique sur le bouton **Import CSV dataset** pour charger tous tes utilisateurs (Patiente pendant que l'ordinateur travaille).
2. Ensuite, va dans le **Dashboard** et clique sur **Run normalization pipeline**. Cela va ranger le cerveau de l'Intelligence Artificielle pour les recommandations.
3. Enfin, tu peux aller dans la section **Jobs**, créer une offre d'emploi, et cliquer sur **Generate recommendations** pour voir qui est le meilleur candidat !

## CSV format

Required columns:

`id`, `nom`, `prenom`, `email`, `telephone`, `age`, `ville`, `experience_annees`, `poste_actuel`, `entreprise_actuelle`, `education_niveau`, `diplome`, `universite`, `annee_diplome`, `competences_techniques`, `competences_langues`, `langues_niveau`, `experience_detail`, `projets`, `certifications`, `disponibilite`, `pretention_salaire`

Import is **idempotent**: same email → update; new email → insert.

## Roles

- **Admin:** Users (create recruiter/admin, enable/disable, reset password), Import CSV, Jobs CRUD, Run normalization, Generate recommendations per job, Statistics dashboard.
- **Recruiter:** View jobs, Select job, Generate recommendations, View ranked candidates + scores, Open candidate details.
- **Candidate:** Register/login, Edit profile (same structure as CSV), Optional PDF CV upload, View stored profile.

## Project layout

```
public/index.php          # Front controller
app/Core/                 # Router, DB, Auth, Middleware, Csrf, Validator
app/Controllers/          # Auth, Admin, Recruiter, Candidate
app/Models/               # User, Candidate, CandidateProfile, Job, Recommendation, Cv, ImportLog, PipelineLog
app/Views/                # Bootstrap templates (layouts + auth, admin, recruiter, candidate)
app/Services/             # PythonRunner, CsvImporter, NormalizationService, RecommendationService
python/                   # import_csv_to_mysql.py, normalize_profiles.py, recommend.py, extract_pdf_text.py, cv_parser.py, cv_ai_extract.py (PDF → text → sections → regex + optional LLM → JSON)
schema.sql                # MySQL schema
docker-compose.yml        # php-apache + mysql
```

## Environment

Copy `env.example` to `.env` and set:

- `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
- `CSV_DATASET_PATH` (e.g. `/var/www/html/dataset_cvs_5000.csv` in Docker)
- `PYTHON_PATH` (e.g. `python3`)

## Optional: PDF CV upload and parsing pipeline

- Candidate (or Admin) can upload a PDF in **My profile** → Upload CV.
- **Pipeline:**
  1. **Extract text** from PDF (PyMuPDF → pdfplumber → pdfminer → pypdf).
  2. **Detect sections** (FORMATION, EXPÉRIENCE PROFESSIONNELLE, COMPÉTENCES, LANGUES, etc.).
  3. **Regex** for email, phone, LinkedIn, dates.
  4. **Rule-based** parsing for education, experience, skills (keywords).
  5. **Optional AI/NLP** (LLM): job title, summary, education/experience entries, skill extraction — set `CV_LLM_API_URL` (and optionally `CV_LLM_API_KEY`, `CV_LLM_MODEL`) to enable.
  6. **Normalize** into JSON (`structured` + `parsed` for PHP).
- Stored text is used for TF-IDF ranking; parsed fields pre-fill empty profile fields.
- Install: `pip install pymupdf pdfplumber` (see `python/requirements.txt`).
- **AI step (optional, désactivé par défaut):** Sans IA, l’extraction est plus rapide et le résultat repose uniquement sur les règles (sections + regex). Pour activer un LLM (Ollama, OpenAI…) : `CV_AI_ENABLED=1`, `CV_LLM_API_URL=...`, `CV_LLM_MODEL=...`. Un délai de 45 s s’applique ; en cas de dépassement, le pipeline utilise uniquement le parsing par règles.

## CLI (optional)

- **Import CSV:**  
  `python python/import_csv_to_mysql.py --path=/path/to/dataset_cvs_5000.csv`

- **Normalize:**  
  `python python/normalize_profiles.py`

- **Recommendations:**  
  `python python/recommend.py --job_id=123 --top_k=200`

Output is JSON; the app uses it to update the DB (recommendations table) and display results.
"# Smart-ai" 
