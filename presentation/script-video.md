# Script vidéo — Exam Survival Planner

> **Char7 el code kamel b derja.** El script hedha yemchi slide b slide m3a el présentation
> `presentation/index.html`. El muda3a el 9as3a: **~35–36 minutes**.
>
> Kifech test3mel: 7ell `presentation/index.html` fil Chrome → **F11** → bda el tasjil → 9ra
> "T9oul" w baddel el slide m3a el bouton → wala el clavier. Kol slide 3andou el wa9t mte3ou.

---

## 0) Setup 9bal ma tabda (5 min, **ma tsajjelch**)

1. 7ell **WAMP** (Apache + MySQL khaddmin) w jarreb `http://localhost/exam-survival-planner/` marra wa7da.
2. 7ell el fichier `presentation/index.html` fil **Chrome**.
3. **F11** (plein écran). 7eb el barre mte3 les favoris (Ctrl+Shift+B).
4. OBS:
   - `Sources` → **Window Capture** → Chrome.
   - `Sources` → **Audio Input Capture** → el micro.
   - Settings → Video: **1920×1080**, 30 FPS.
   - Settings → Output: MP4 (H.264), bitrate 6000–8000 Kbps.
   - Audio: 48 kHz.
5. 9ra el script marra wa7da b sou9a3 3ali (bla tasjil) bach t3awed l'sanek.
6. **Reset l'slide 1**: 7ell `index.html` bla `#...` fil URL, wala dhar `Home`.
7. Bda el tasjil. El boutons **← →** fil rukn el ymen. `O` = vue d'ensemble, `F` = fullscreen.

> **Nas7a:** Sajjel **kol chapitre b wa7dou** (Intro, Architecture, …) w ba3d jam3hom fil montage.
> Hedha yna77ilek el stress mte3 "8alta wa7da w na3awed el kol".

---

## 1) Plan de tournage (timeline)

| Chapitre | Slides | El wa9t |
|---|---|---|
| Intro & mode d'emploi | 1–2 | 0:00 – 1:10 |
| Architecture & structure | 3–8 | 1:10 – 7:00 |
| Config & base de données | 9–15 | 7:00 – 13:50 |
| Models | 16–19 | 13:50 – 17:50 |
| Controllers | 20–24 | 17:50 – 22:30 |
| Views | 25–26 | 22:30 – 24:20 |
| JavaScript | 27–29 | 24:20 – 26:50 |
| L'algorithme | 30–33 | 26:50 – 30:20 |
| Parcours utilisateur | 34–36 | 30:20 – 32:50 |
| Sécurité, erreurs, fin | 37–40 | 32:50 – 36:00 |

---

## Slide 1 — Intro (0:00 – 0:30)

**T7ell:** Slide 1. Chouf el caméra, baddel el sou9a3.

**T9oul:**
> Ahla w marhba. Fi el video hedha bech nfassroulk **el projet kamel** : chnowa ya3mel, kifech m9assem, w kifech kol fichier yekhdem m3a l'ekher. Ma test7a9ch tkoun developpeur — bech nemchi b tartib, men l'kbir l'sghir. El projet esmou **Exam Survival Planner** : site b PHP w MySQL ysa3ed etudiant yorganisi révisions mte3ou w ya7seb planning automatique 3al 30 jour jeyyin. Yalla nabdaw.

---

## Slide 2 — Kifech test3mel el slides (0:30 – 1:10)

**T7ell:** Slide 2. Dour 3al claviers b el souris 7in t9oul 3lihom.

**T9oul:**
> 9bal ma nabdaw, chwaya mode d'emploi. Bech tbadal el slides b el clavier : el flèche el ymen wala **Space** l'jeya, el flèche el ysar l'9bal. El bouton **O** y warek el liste kamla mte3 el slides, w **F** y7ott el plein écran. El fichier hedha m7adher bach tsajjlou : kol slide 3andha char7 mte3ha fil fichier **script-video.md**. Donc ma t7tajch t7fad 7atta 7aja — 9ra w baddel.

---

## Slide 3 — Chnowa ya3mel el site? (1:10 – 2:10)

**T7ell:** Slide 3. Dour 3al 6 cartes wa7da wa7da b el yed (wala khalliha).

**T9oul:**
> El fekra el asasiya : etudiant y7ott data mte3ou, w el site ya7seblou planning. 3andna setti 7ajat. **Awwel**, compte : inscription w connexion, w kol utilisateur ychouf ken data mte3ou. **Thani**, matières : esm, difficulté men 1 l'5, w coefficient. **Thaleth**, examens : date l'kol matière. **Rabe3**, disponibilités : 9adeh se3a tnajjem t9ra kol nhar. **Khames**, el planning : el site y9assem el heures automatiquement 3al 30 jour. W **sedes**, statistiques w graphique. Kol 7aja men hedhom 3andha fichier w logique mte3ha — bech nchoufhom wa7ed wa7ed.

---

## Slide 4 — Les 3 étages (2:10 – 3:10)

**T7ell:** Slide 4.

**T9oul:**
> Ay site web mabni 3al 3 étages. **El client** : el navigateur, Chrome. Houwa li yaffichi HTML w CSS w yekhdem JavaScript — el 7aja li tchoufha b 3inik. **El serveur** : Apache w PHP. Houwa li y9ra el talab, yverifi, w y7adher el page. W **el base de données** : MySQL, el armoire mte3 el data. El cycle : navigateur yab3ath talab → PHP yverifi w y3ayet l'base → el base trajja3 data → PHP y7adher HTML wala JSON → navigateur yaffichi. Methal bsi7 : client fil restaurant, serveur, w makhzen.

---

## Slide 5 — Les langages (3:10 – 3:50)

**T7ell:** Slide 5.

**T9oul:**
> Fi projetna 5 langages, w kol wa7ed 3andou khedma. **PHP** fil serveur : logique, validation, sécurité, SQL. **SQL** fil MySQL : jib, zid, baddel, amsa7. **HTML** fil navigateur : structure — formulaires, tableaux. **CSS** : décoration. W **JavaScript** fil navigateur : validation, aperçus, génération bla reload, w graphique. **Mohim** : el projet **bla framework** — ni Laravel ni React. Kol chay maktoub natif. Hedha ymken yban 9dim, ama 7ouwa a7sen 7aja bach tfahm el asl.

---

## Slide 6 — MVC / restaurant (3:50 – 4:50)

**T7ell:** Slide 6. 7ott el souris 3al 4 cartes.

**T9oul:**
> El projet m9assem b tari9a esmha **MVC**. Nfassarha b methal restaurant. **El router** = maître d'hôtel : ychouf chkoun talab chnowa w ywajjah. **El controller** = chef de salle : yverifi el commande — validation w sécurité. **El model** = magasinier : yjib w y7ott el données fil base. W **el view** = el plat : HTML li ychoufou el client. Donc **M**odel data, **V**iew affichage, **C**ontroller décision. El fayda : kol chay fi blasetou, w el sécurité ma tetnassach fil kol page.

---

## Slide 7 — Structure des dossiers (4:50 – 5:50)

**T7ell:** Slide 7. 9ra el tree b el souris men l'fo9 l'te7t.

**T9oul:**
> Hetha tartib el dossier. **assets** : CSS w JS. **config** : el connexion w el bootstrap. **controllers** : 5 contrôleurs. **database** : schema w seed. **models** : 5 modèles. **views** : 12 fichier HTML. W fil racine : **index.php** — el router — w 3achra fichiers sghar : login, register, dashboard, subjects, exams, availability, planner, statistics, account, logout. **El 9a3ida** : les fichiers racine w `assets` public — 3andhom adresse. L'ba9i **interne** — ma yet7ellouch direct men navigateur. W el documentation : README, PDF w image — mch code.

---

## Slide 8 — Racine vs views (5:50 – 7:00)

**T7ell:** Slide 8.

**T9oul:**
> Hetha so2al yet3awed bzf, donc nfassrouh b d9a. **Fichiers racine** = el biban. 3andhom adresse fil navigateur, w kol wa7ed fih sett lignes bark : y9oul "ana page subjects" w y3ayet l'router. Ma fihomch HTML wala SQL. **Fichiers fil views** = les pièces men dakhel. Ma 3andhomch adresse, yet7ellou ken b `require` men el code, w fihom HTML bark — ma fihomch SQL wala décision. El parcours : `subjects.php` el bab → `index.php` el router → controller yverifi → model yjib men base → view taffichi. 3alech m9assmin hakka? Bach el vérification mte3 connexion w sécurité tkoun fi blasa wa7da, w el code yeb9a nadi.

---

## Slide 9 — index.php (7:00 – 8:00)

**T7ell:** Slide 9.

**T9oul:**
> **index.php** howa el 3a9l. El fichiers sghar fil racine ma fihomch logique — ken ticket. Chnouwa yekhdem el router? Ychouf `page`. Ila el action `generate` → y3ayet l'générateur w yrajja3 JSON. Ila `logout` → déconnexion. Ila `login` wala `register` → pages publiques 9bal ay vérification. Ila `home` → accueil public. W el ba9i : pages privées — yverifi el connexion b `require_auth()` w ba3d y3ayet l'controller el mounasib. **Hedha** el wa7ed fil racine li fih logique 7a9i9iya — l'ba9i ken y3aytoulou.

---

## Slide 10 — Parcours d'une requête (8:00 – 9:10)

**T7ell:** Slide 10. 9ra el steps wa7ed wa7ed b el souris.

**T9oul:**
> Nchoufou 7aja wa7da b detay : kifech tzid matière. **1)** T7ell `subjects.php` — el fichier sghir y9oul page subjects w y3ayet `index.php`. **2)** `bootstrap.php` y7ell el session, ychargi les models w controllers, w y7adher les fonctions 3amma. **3)** `index.php` yverifi el connexion — ila connecté, y3ayet `SubjectController`. **4)** El controller yverifi el CSRF, y9ra el données men el formulaire, w yvalidi. **5)** El model ydir `INSERT` b requête préparée m3a `user_id`. **6)** Ila kol chay mrigel — message flash w redirection. **7)** El page t3awed t7ell, el layout yaffichi el message w el view taffichi el liste. Nafs el tari9a l'exams, dispos, compte…

---

## Slide 11 — bootstrap: session (9:10 – 10:00)

**T7ell:** Slide 11.

**T9oul:**
> El session kima bracelet. Mora ma tconnecti, el serveur ya3tik bracelet fih identifiant mte3 el compte, w y7afdhou fil cookie. **HttpOnly** = JavaScript ma y9rach el cookie. **SameSite** = ma yetb3athch m3a formulaires men sites kharjin. **Secure** = ken m3a HTTPS. Zid **strict mode**. W mora el login wala ta8yir el password, el bracelet yetbaddel b `session_regenerate_id(true)` bach 7add ma yestaghallou. Zid 3al hedha : el message flash — ykhazzen message fil session, el layout y9rah w yamsa7ou, donc yban **marra wa7da** bark.

---

## Slide 12 — bootstrap: fonctions (10:00 – 11:00)

**T7ell:** Slide 12. Dour 3al tableau.

**T9oul:**
> Hetha el caisse à outils mte3 el projet. `e()` : yéchappe HTML — ay 7aja jeya men el user ma tetfassarch kima HTML, hedha 7maya men **XSS**. `post_string` w `post_int` : y9raw valeur men el formulaire w yverifiw el type. `csrf_token` : yasna3 jeton 3achwa2i w y7afdhou fil session. `verify_csrf` : y9abel el jeton — ila ghalet, **419** w ywa9ef. `current_user_id` : chkoun connecté. `require_auth` : ila ma connectitch, redirection l'login. `redirect` : redirection b **liste m9ayda** — ma tnajjemch twajjah l'site kharji. W `set_flash` : message temporaire. El fonctions hedhom yet3awdou f kol page — donc maktoubin marra wa7da hne.

---

## Slide 13 — config/database.php (11:00 – 12:00)

**T7ell:** Slide 13.

**T9oul:**
> Hetha el connexion l'MySQL. **1)** Y9ra les variables d'environnement — wala les valeurs mte3 WAMP : localhost, root, bla password. **2)** Yverifi esm el base b regex bach ma ykounch injection. **3)** Yconnecti l'serveur w ydir `CREATE DATABASE IF NOT EXISTS` — donc el base tet3amel wa7adha. **4)** Yconnecti l'base w y9ra `schema.sql` — kol instruction y-executiha. Donc ma t7tajch t-importi b yeddek. **5)** Y7afdha fil mémoire bach ma y3awedch yconnecti fil kol requête. W les options : **exception** = ay 8alta SQL tbi9i, w **emulate prepares false** = requêtes préparées 7a9i9iya — hedha mohim l'sécurité.

---

## Slide 14 — 5 tables (12:00 – 13:00)

**T7ell:** Slide 14. 9ra esm kol table.

**T9oul:**
> El base fiha 5 tables. **users** : el comptes — esm, email unique, password haché. **subjects** : el matières — user, esm, difficulté, coefficient. **exams** : el date mte3 el examen — kol matière 3andha examen wa7ed maximum. **availabilities** : el heures disponibles — kol user w kol nhar ligne wa7da. W **study_plans** : el séances mte3 el planning — user, matière, date, w 9adeh se3a. **Kol table** = sujet wa7ed. El relations hiya li terbet'hom b3adhhom — kima bech nchoufou fil slide jeya.

---

## Slide 15 — Relations + contraintes (13:00 – 13:50)

**T7ell:** Slide 15.

**T9oul:**
> El relations : user 3andou **bzf matières**. Kol matière 3andha **0 wala 1 examen**. User 3andou **7 disponibilités** — wa7da l'kol nhar. W el séances merbtin b user w matière. W el base t7mi rou7ha b 3 chmayet. **CASCADE** : tamsa7 user → kol chay mte3ou ytamsa7 ; tamsa7 matière → el examen w séances mte3ha. **UNIQUE** : ma tnajjemch tzid 2 matières b nafs esm l'nafs user, wala 2 examens l'nafs matière. W **CHECK** : difficulté 1–5, coefficient 0.1–20, heures 0–12. Donc 7atta ila el PHP yghallet, el base terfodh el valeur ghalta. Hedha **7maya double**.

---

## Slide 16 — Model User (13:50 – 14:50)

**T7ell:** Slide 16.

**T9oul:**
> Tawwa el models. El model howa el wa7ed li y7akki m3a MySQL — ma fihch HTML. **User** 3andou : `findByEmail` yjib el compte m3a el hash bach nverifiw el password ; `create` yzid compte w yhache el password 9bal el `INSERT` ; `find` yjib el compte **bla** password l'affichage ; `findForAccountUpdate` yjib m3a password bach nverifiw el 9dim ; `emailInUseByAnotherUser` ychouf email mch mstakhdem 3and 7add ekher ; w `updateAccount` ybaddel nom/email — w el password ken ila 3titou wa7ed jdid. **El hash** mch chiffrement : ma yetfakch. `password_verify` howa li y9abel.

---

## Slide 17 — Model Subject (14:50 – 15:50)

**T7ell:** Slide 17.

**T9oul:**
> **Subject** : `allForUser` yjib el liste m3a date examen — b `LEFT JOIN` bach 7atta matière bla examen tban. `create`, `update`, `delete` — w fil update w delete dima `WHERE id AND user_id` : ma tnajjemch tmodifi matière mte3 7add ekher. `belongsToUser` yverifi el propriété 9bal ay 3amaliya. `countForUser` l'dashboard. W `planningData` yjib ken el matières li 3andhom examen futur — b `INNER JOIN` — 7it el générateur lezmou date. **El filtre `user_id`** howa el 7maya el asasiya fil kol requête.

---

## Slide 18 — Model Exam (15:50 – 16:50)

**T7ell:** Slide 18.

**T9oul:**
> **Exam** : liste, `upsert`, update, delete, count, w prochain examen. El 7aja el mohimma : **upsert**. Nafs requête tzid wala tbaddel : ila el matière 3andha déjà examen — `UNIQUE` 3al `subject_id` — ybaddel el date ; sinon yzid examen jdid. `nextForUser` yjib a9rab examen futur — yet3amel bih dashboard. El update w delete dima b join 3al `subjects` w `user_id`. W **el format mte3 el date** — JJ/MM/AAAA — ma yetverifich hne ; yetverifi fil controller, kima bech nchoufou.

---

## Slide 19 — Availability + StudyPlan (16:50 – 17:50)

**T7ell:** Slide 19.

**T9oul:**
> **Availability** : 3andha liste mte3 7 ayem — Monday→Lundi… Sunday→Dimanche. `allForUser` yjib el heures w **ymala les jours na9sin b zéro** — donc el view dima tel9a 7 champs. `saveForUser` ydir upsert **kol nhar b wa7dou** — donc tnajjem tbaddel ken nhar wa7ed. **StudyPlan** : `totalHours` yjama3 el séances futures ; `upcomingForUser` yjib liste m3a limite ; `upcomingTotals` yjama3 b `GROUP BY` matière l'graphique ; w **`replaceGenerated`** — hedha mohim — tefta7 **transaction** : tamsa7 el période, tzid jdid, w ba3d `commit`. Ila sar mochkel fil milieu, `rollBack` — ma yeb9ach planning noss.

---

## Slide 20 — Controllers + Auth (17:50 – 18:50)

**T7ell:** Slide 20.

**T9oul:**
> El controllers y9arrrou. **Auth** : inscription w connexion. Ila déjà connecté → dashboard. Ila POST : CSRF w y9ra el champs. Fil **inscription** : nom, email valide, password 8 caractères, confirmation, w email mch mstakhdem. Ila kol chay mrigel : `create` → `session_regenerate_id` → 7ott el user fil session → flash → dashboard. Fil **connexion** : yjib el user b email, w `password_verify` ; ila ghalet, message **wa7ed 3am** — ma n9ollouch "email ghalet" wala "password ghalet" bach ma n3awnouch 7add ykhammin. W **logout** : CSRF, clear session w cookie, `session_destroy`, w redirection.

---

## Slide 21 — Account (18:50 – 19:40)

**T7ell:** Slide 21.

**T9oul:**
> **Account** : modification nom, email w password. Awwel `require_auth` w yjib el compte. Ila el compte ma b9ach mawjoud → déconnexion. Ila POST : CSRF w y9ra les champs. El validation : nom, email, **el mot de passe actuel** — 7it ay modification lezmha el 9dim — w ila 7awel ybaddel, el jdid ≥ 8 w confirmation mrigla. W email mch mstakhdem 3and 7add ekher. El variable **`passwordChangeRequested`** : ila el jdid wala el confirmation mch farghin — ya3ni 7awel ybaddel. Ila ma 3tach password jdid, el 9dim yeb9a. W fil 8alta, y3awed y7ott el valeurs elli ktebhom bach ma ykhasrouch.

---

## Slide 22 — SubjectController (19:40 – 20:40)

**T7ell:** Slide 22.

**T9oul:**
> **SubjectController** fih 2 actions. **Delete** : y3ayet `delete(id, userId)`. Ila trajja3 `false` — ya3ni el matière ma mawjoudach wala mch mte3ek — message "introuvable ou accès refusé". Sinon flash w redirect. **Save** : y9ra id, esm, difficulté w coefficient. El validation : esm ≤ 100, difficulté 1–5, coefficient 0.1–20. Ila `id > 0` → modification ; sinon → création. W ila el `UNIQUE` tmur9 — nafs esm l'nafs user — `catch 23000` w message wad7 "déjà une matière avec ce nom". W `?edit=ID` : ylawwej fil liste mte3 el user bark — ma yjibch matière mte3 7add ekher 7atta law baddel el id fil URL.

---

## Slide 23 — ExamController (20:40 – 21:40)

**T7ell:** Slide 23.

**T9oul:**
> **ExamController** — hne el 7aja el mohimma hiya **validation mte3 el date**. El formulaire yekteb JJ/MM/AAAA. Awwel : regex bach nchoufou el format. Ba3d `DateTimeImmutable::createFromFormat` b `!d/m/Y`. W ba3d 2 contrôles : **el format yetraja3 kif kif** — bach `31/02` ma temchich, 7it `DateTime` ynajjem y-sal7ha l'Mars — w **el date mch fil passé** : `Y-m-d >= date('Y-m-d')`. Mora hedha : nverifiw el matière mte3 el user (`belongsToUser`), w ba3d `upsert` ila jdid wala `update` ila 3andou id. W `catch 23000` = "déjà un examen 3al matière".

---

## Slide 24 — PlannerController (21:40 – 22:30)

**T7ell:** Slide 24.

**T9oul:**
> **PlannerController** fih 3 méthodes. **`index`** : page planning — yjib el séances mte3 30 jour, yjib les totaux par matière, w y7seb el pourcentage b `max(1, total)` bach ma y9assemch 3al zéro. **`availability`** : page dispos — ila POST, yverifi el CSRF, yverifi elli `hours` tableau, w ba3d loop 3al 7 ayem : kol valeur entier bin 0 w 12. Ila kol chay mrigel → `saveForUser` → flash → redirect. W el méthode el kbira — **`generate`** — bech nfassrouha fil chapitre mte3 l'algorithme.

---

## Slide 25 — Views + layout (22:30 – 23:20)

**T7ell:** Slide 25.

**T9oul:**
> El controller y7adher el variables w ba3d y3ayet l'layout. Chnouwa el layout? El **coquille** : `<head>` w CSS w JS, el sidebar b el menu, el topbar b el nom mte3 el user, el message flash, w **`require $viewContent`** — el page mte3 el routeur t7ell fil wost. Donc el menu ma yet3awedch fil kol fichier. El layout y9ra el flash men el session w yamsa7ou — yban marra wa7da. W fil `<head>` 3andna meta CSRF bach JavaScript yab3ath el jeton fil `fetch` mte3 el génération.

---

## Slide 26 — Views + e() (23:20 – 24:20)

**T7ell:** Slide 26.

**T9oul:**
> Kol view testanna variables m3ayna men el controller : dashboard testanna counts w plan w chart ; subjects testanna el liste w el matière li tet7awel ; exams kif kif ; availability el heures ; planner el plan ; statistics el totaux ; w account el compte w errors. **Mohim bzf** : kol valeur dynamique tet3adda b **`e()`**. 3alech? Ila esm matière fih `<script>`, `e()` y7awlou l'texte 3adi w ma yekhdemch — hedha 7maya men **XSS**. W `chart.php` yersem SVG : text + rectangle mte3 el 5alfiya + rectangle mte3 el barra — b `width = 350 × pourcentage / 100`. W yet3awed yet7ell fil dashboard, planner w statistics — view wa7da, 3 pages.

---

## Slide 27 — JavaScript role (24:20 – 25:00)

**T7ell:** Slide 27.

**T9oul:**
> El JavaScript ma yekhdemch 3al serveur — yekhdem fil navigateur. 6 blocs. **Validation** : confirmation password w champs requis 9bal ma yetb3ath el formulaire. **Aperçus** : score priorité yetbaddel direct m3a difficulté w coefficient w date. **Dispos** : total hebdomadaire yet7seb fil 7in. **Génération** : `fetch` yab3ath talab w yjib JSON bla reload. **Graphique** : yersem SVG. W **suppression** : `confirm` 9bal ma tamsa7. Kol chay yet7ell mora `DOMContentLoaded` — ya3ni mora ma el HTML ywajed.

---

## Slide 28 — JS validation + aperçus (25:00 – 25:50)

**T7ell:** Slide 28.

**T9oul:**
> Chwaya detay. El confirmation mte3 el password : `setCustomValidity` b message ila ma yetsabbach. El suppression : `window.confirm` — ila el user y9oul "Non", `preventDefault` w ma yetb3athch chay. W el aperçus : fil formulaire mte3 el matière, `difficulty × 4 + coefficient × 3` w yzid " + urgence". Fil formulaire mte3 el examen : y9ra el date JJ/MM/AAAA, yverifi elli date 7a9i9iya b `Date.UTC` round-trip, w y7seb `+30 − jours`. **Ama** — hedha **aperçu bark**. El 7seb el 7a9i9i dima fil PHP. JavaScript yet2amanch.

---

## Slide 29 — JS fetch + rendu (25:50 – 26:50)

**T7ell:** Slide 29.

**T9oul:**
> Fil bouton "Générer" : `fetch` l'`planner.php?action=generate` b méthode POST, el header CSRF, w `credentials same-origin` bach yab3ath el cookie mte3 el session. Y9ra el réponse b `response.json()`. Ila `response.ok` faLS — status 4xx/5xx — yaffichi el message men el serveur. Sinon : `renderSchedule` yersem el liste, w `renderChart` yersem el graphique. **`renderSchedule`** yasna3 les éléments b `textContent` — mch `innerHTML` — donc el data ma tetfassarchch kima HTML. **`renderChart`** yasna3 text w rect mte3 SVG w légende b couleurs.

---

## Slide 30 — Algo: priorité (26:50 – 27:40)

**T7ell:** Slide 30.

**T9oul:**
> Tawwa el 9alb mte3 el projet. El générateur y7seb **priorité** l'kol matière : difficulté × 4 + coefficient × 3 + (30 − 3aded ayem 9bal el examen). **Difficulté** 3aliya tzid. **Coefficient** 3ali yzid. W **urgence** : 9al el examen 9reb, 9al el (30 − jours) akber. `diff()->format('%r%a')` trajja3 signe w 3aded ayem — mathalan +8 wala −3. W ila el priorité tale3 négative — el examen b3id bzf — yzid **nafs décalage** l'kolhom : el classement ma yetbaddelch, ama les poids yeb9aw positifs.

---

## Slide 31 — Algo: exemple (27:40 – 28:30)

**T7ell:** Slide 31.

**T9oul:**
> Methal b 3 matières. **Mathématiques** : difficulté 5, coefficient 4, examen 3al 8 ayem → 20 + 12 + 22 = **54**. **Réseaux** : 4 w 3, examen 15 jour → 16 + 9 + 15 = **40**. **Java** : 3 w 2, examen 22 jour → 12 + 6 + 8 = **26**. Donc Math l'awwel, ba3d Réseaux, ba3d Java. W el 4 étapes mte3 el générateur : 7seb el priorité, rattab men l'akber, 9assem el heures, w sauvegarde b transaction.

---

## Slide 32 — Algo: distribution (28:30 – 29:30)

**T7ell:** Slide 32. 9ra el tableau.

**T9oul:**
> Kifech yet9assem el wa9t? El ratio = **priorité / (heures déjà 3titha + 1)**. Awwel se3a : Math 54, Réseaux 40, Java 26 → **Math**. Thani : Math walla 54/2 = 27, Réseaux 40 → **Réseaux**. Thaleth : Math 27, Réseaux 20, Java 26 → **Math** — 27 akber men 26. Rabe3 : Math 18, Réseaux 20, Java 26 → **Java**. Khames : Math 18, Réseaux 20, Java 13 → **Réseaux**. **El fekra** : el matière li tekhou se3a, el ratio mte3ha yen9as — donc el ba9i yel7a9. Hakka 7atta matière ma tebla3ch el kol. W **charte** : ma ta9rach 3al matière mora date examen mte3ha — el condition `exam_date >= dateKey`.

---

## Slide 33 — Algo: sauvegarde + JSON (29:30 – 30:20)

**T7ell:** Slide 33.

**T9oul:**
> Ba3d el distribution : el heures yetjam3ou fil tableau `daily` — date w matière. Y7awwel l'items. W `replaceGenerated` tefta7 transaction : **DELETE** el séances mte3 el période, **INSERT** el jdid, w **commit**. Ila sar mochkel — `rollBack`. Hakka ma yeb9ach planning partial. W el réponse JSON : message, schedule — liste mte3 ayem m3a séances — totals par matière m3a pourcentage, w total heures. El JavaScript y9ra el JSON hedha w yersem direct. **Hedha** el lien bin el serveur w el navigateur.

---

## Slide 34 — Flux auth (30:20 – 31:10)

**T7ell:** Slide 34.

**T9oul:**
> Nchoufou el parcours men 3in el user. **Inscription** : validation, hash, insert, session, dashboard. **Connexion** : email, `password_verify`, session, dashboard ; w ila ghalet — message 3am. **Déconnexion** : form POST m3a CSRF, clear session w cookie, destroy, login. **3alech mch lien GET?** 7it ay lien men site kharji ynajjem ykharrej el user — hedha attaque CSRF. Donc el logout lezmha requête POST m3a jeton.

---

## Slide 35 — Flux data (31:10 – 32:00)

**T7ell:** Slide 35.

**T9oul:**
> **Matière** : save → validation → create wala update → flash → redirect. Ila nafs esm — message. **Examen** : save → date JJ/MM/AAAA, mch passé, matière mte3ek → upsert wala update → message. **Dispos** : `hours[Day]` → kol nhar 0–12 → upsert → message. W el 9a3ida el dhabiya : **validation HTML** l'confort mte3 el user, **validation PHP** hiya el 7a9i9iya, w **contraintes SQL** k7it el ekher. Ila wa7da tfachel, el ba9i y7mi.

---

## Slide 36 — Flux planning + stats (32:00 – 32:50)

**T7ell:** Slide 36.

**T9oul:**
> **Génération** : bouton → fetch → ila session expirée 401, ila CSRF ghalet 419, ila ma 3andekch data 422 → sinon algo → transaction → JSON → rendu direct. **Dashboard** : yjib 3aded matières w examens, a9rab examen, total heures, séances 30 jour, w chart. **Statistiques** : nafs les totaux + `planningData` + 7seb priorité + `usort` → matière l'akther priorité + insight. Nafs formule mte3 el générateur — donc el "matière à surveiller" cohérente m3a el planning.

---

## Slide 37 — Sécurité (32:50 – 33:50)

**T7ell:** Slide 37. Dour 3al tableau.

**T9oul:**
> El sécurité mch 7aja wa7da — 7 chmayet. **Hash** : el base ma tkhazzench password clair. **Session** : HttpOnly, SameSite, Secure. **Regenerate** : mora login wala password. **CSRF** : jeton w `hash_equals`. **SQL injection** : prepare w execute. **XSS** : `e()` fil views w `textContent` fil JS. **Propriété** : `WHERE user_id` w `belongsToUser` fil kol 3amaliya. Zid : redirection b liste m9ayda, transaction, validation double, w regex 3al esm el base. **Hedha** li yfarre9 projet "yekhdem" men projet "yekhdem w safe".

---

## Slide 38 — 7alat ghalta (33:50 – 34:40)

**T7ell:** Slide 38.

**T9oul:**
> Chnouwa ysar fil 7alat ghalta? Ma connectitch w t7ell page privée → redirection login. CSRF ghalet → **419** w message. Session expirée fil bouton → **401** JSON. Ma 3andekch matière b examen → **422** JSON. Ma 3andekch se3a → **422**. Examen 3adda → ma techkedhch se3a mte3ou. Page ma mawjoudach → **404**. W t7ell `views/...` direct men URL → erreurs 7it el variables mch mawjoudin, ama **ma fammech fuite data**. Hedha kol prévu — mch crash random.

---

## Slide 39 — Améliorations (34:40 – 35:20)

**T7ell:** Slide 39.

**T9oul:**
> Chwaya nas7a l'ba3d. **1)** El formule mte3 priorité m3awda fi 3 blayes — a7sen fonction wa7da partagée. **2)** Dashboard w statistics logique mte3hom fil router — a7sen controller l'kol wa7ed. **3)** `LIMIT` fil séances ymken y9ass data m3a bzf matières — a7sen pagination. **4)** Fil production, a7sen `.htaccess` yamna3 el direct access l'views w config. **5)** Zid tests automatiques l'algorithme. **6)** Wa7ed style mte3 textes — "tu" wala "vous", mch lekleka. Hedha kol ma yna9es 3al valeur mte3 el projet — bal3aks.

---

## Slide 40 — Résumé + tournage (35:20 – 36:00)

**T7ell:** Slide 40.

**T9oul:**
> Résumé b 4 lignes. **Racine** : biban w router. **Controller** : validation w décision. **Model** : SQL préparé m3a filtre user. **View w JS** : HTML b `e()` + génération AJAX. El générateur : priorité, ratio, transaction. W el sécurité : hash, session, CSRF, prepared statements, ownership, escape. **Hedha** el projet kamel. Ila 7bebt t3awed, el slides ma3ak w el script ma3ak. Bsa7tk fil présentation, w nchallah tnejje7. 🎬

---

## 2) Nas7a ekhtra l'tasjil

- **Ma t9rachch b sor3a.** El script maktoub b ~140 kelma fil d9i9a — normal. 3awed ay slide t7eb.
- **Khallil pauses.** Mora kol idée, chwaya soukout — yna77i el stress w y3awen el montage.
- **El souris:** 7arreklek b chwaya bach tchouf el tableau/el code — ma t7arrekelhach bzf.
- **El micro:** 9arreb men femmek, 7ell el noise suppression fil OBS.
- **El premier 10 secondes:** bda b sou9a3 3ali w bta9a — houma li y9arrrou ila 7add ykemmel.
- **Ila 8let:** ma t7awelch t9ass — 7ott pause 2 secondes w 3awed el jomla; fil montage tetna77a.
- **Segments:** 10 chapitres = 10 fichiers. Ashal bzf men 36 minutes wa7da.

**El montage (facultatif):** ta9ta3 el pauses, tzid titre mte3 kol chapitre, w intro/outro 5 secondes. Ma t7tajch transitions — el contenu howa el mohim.

---

## 3) Fichiers

- `presentation/index.html` — el slides (7ellha fil Chrome).
- `presentation/script-video.md` — el script hedha.
- `presentation/README.md` — mode d'emploi 9sir ila 7bebt tpartagi m3a 7add ekher.
