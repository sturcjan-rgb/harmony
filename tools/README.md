# Nástroje

- `harmony-seed/` – jednorázový plugin, který na stagingu naplnil rozvrh (podle memberzone k 9. 12. 2026), otevírací dobu, kategorie lekcí a osobní trenéry. Po aktivaci se sám vypne; na webu nemá zůstat.
- `harmony-seed-trainers/` – jednorázový převod profilů trenérů do jednotné struktury (O mně, Certifikace, Služby, Úspěchy, Cena, Citát). Původní obsah zálohuje do metadat `_harmony_old_content`, duplicitní profily (2833, 9564, 10605) převádí do konceptu a napojuje lektory v rozvrhu na profily.
