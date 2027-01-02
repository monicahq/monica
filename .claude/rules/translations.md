---
paths:
  - "lang/**"
  - "config/localization*.php"
---

# Translations

How each language punctuates and addresses its reader. The strings and the `monica:localize` workflow are in the [translations skill](../skills/translations/SKILL.md).

## How the rules are enforced

- Each locale declares its rules under `typography` in its `config/localization.php` entry; `php artisan monica:localize --check` refuses a value breaking one. A locale declaring nothing is not checked.
- A locale names the characters it uses, never the ones it refuses: declaring `apostrophe` or `quotes` makes every other one wrong for it. (German closes with `“`, so it could not also refuse it.)
- Text between backticks is code and `:placeholders` are skipped, so a JSON sample keeps its straight quotes and colons.
- Each rule judges one value on its own, so the check names the value and the rule.

## French (`fr_FR`)

- **Apostrophe**: always `’` (U+2019), never `'`: `l’image, aujourd’hui, qu’il`.
- **Space before a double mark**, non-breaking so the mark never wraps alone (Imprimerie nationale): U+00A0 before `:`, U+202F before `;`, `!`, `?`. Write them in `config/localization.php` as `"\u{00A0}"` and `"\u{202F}"`; `lang/fr_FR.json` stores the characters themselves (unescaped Unicode). A placeholder colon takes no space: `Supprimer :name ?` has a space before `?` only.
- **Quotation**: `«` and `»` with U+202F inside each, never `"` or `“ ”`: `Supprimer « :name » ?`.
- **Address**: always *vous*, never *tu*. The check refuses `tu`, `toi` and `tes`, not `ton` and `ta`, which are also ordinary words (`un ton`); it keeps no exception list.
- Not covered here: number and date formats (per user settings), which wording a number takes (counted phrases in [code-style.md](code-style.md)), word choice and tone (the translations skill), content users wrote (never touched).

## American English (`en_US`)

A translation of the British source strings. Keys stay as written in the code; only a value that an American reader would write differently changes.

- **Spelling**: Merriam-Webster: `color`, `favorite`, `organize`, `catalog`, `canceled`, `license`, `jewelry`, `traveling`.
- **Words**: `ZIP code` (`postal code` in a general sentence), `cell phone` for a telephone, `vacation` for a holiday taken, `movie`, `deductible` for an insurance excess, `right away`, `anymore`, `afterward`, `check` for tick.
- **Lists**: a serial comma before the last of three or more: `folders, notes, and lists`.
- **Quotation**: `“` and `”`, with a period or a comma inside the closing mark.
- **Apostrophe**: always `’` (U+2019).
- **Dates and examples**: month before day (`June 14, 2019`), `Dr.` and `Mrs.` with a period, United States telephone numbers in the `(570) 555-0123` form.

## French, Canada (`fr_CA`)

Quebec French, following the Office québécois de la langue française (OQLF).

- **Apostrophe**: always `’` (U+2019).
- **Space before a mark**: U+00A0 before `:`, and no space before `;`, `!`, `?`: `Supprimer :name?`. The check enforces the colon only, since a rule can require a space and cannot refuse one.
- **Quotation**: `«` and `»` with U+00A0 inside each: `Supprimer « :name »?`.
- **Address**: always *vous*, never *tu*.
- **Words**: courriel (never e-mail), texto, téléverser, cellulaire, témoin (cookie), pourriel, à code source ouvert. Déjeuner, dîner and souper are breakfast, lunch and dinner. The plan somebody pays for is a *forfait*. Save is *enregistrer*; *sauvegarde* means a backup.
- `fr_FR` answers a bare `fr` and every French region other than Canada. The user guide and the marketing site have no Canadian edition and serve the French one.

## Other locales

| Locale | Apostrophe | Quotation | Note |
| --- | --- | --- | --- |
| `en` | `’` | `“…”` | Source language: its strings are the keys, written in code. Not checked, since failing the build over an apostrophe in a `__()` call is a code decision. |
| `en_US` | `’` | `“…”` | Its section is above. |
| `bg_BG` | `’`, rare in Bulgarian | `„…“` | The reader is addressed politely, with a capital letter (Вие, Ви, Ваш). Short commands on buttons, menus and links use the singular imperative (`Запази`), familiar on purpose, as Bulgarian software does. Sentences, hints and placeholders that address the reader use the polite plural (`Изберете`), logs the past tense with no subject (`Създаде акаунта`). |
| `cs_CZ` | `’`, rare in Czech | `„…“` | Readers are addressed formally, in lower case (vy). Buttons use the infinitive (`Uložit`), instructions the imperative (`Vyberte`). |
| `hr_HR` | `’`, rare in Croatian | `„…”` | Standard Croatian, not Serbian. Readers are addressed as `vi`, in lower case. Buttons use the second person singular imperative (`Spremi`), as Croatian software does. |
| `de_DE` | `’` (`geht’s`, `Hans’ Buch`) | `„…“` | Only language opening low and closing high; `“…”` there quotes the English way. |
| `es_ES` | none | `«…»` (RAE) | Opens questions with `¿` and exclamations with `¡`; the check cannot require it. |
| `es_419` | none | `“…”` | Latin American Spanish, usted everywhere. Opens questions with `¿` and exclamations with `¡`; the check cannot require it. |
| `pt_PT` | none | `«…»` | |
| `pt_BR` | none | `“…”` | The one deliberate difference from `pt_PT`, and why they are two locales. |
| `nl_NL` | `’` (`auto’s`, `Anna’s`, `’s ochtends`) | `“…”` | |
| `it_IT` | `’` (`l’amico`, `un’altra`) | `«…»` | |
| `tr_TR` | `’` (`Monica’dan`, `5 MB’a`), grammatical | `“…”` | |
| `uk_UA` | `’` (`обов’язковий`) | `«…»` | No space inside the quotation marks. The reader is `ви`: the check refuses `ти` and its forms. 2019 orthography, Ukrainian words rather than Russian loans. Logs use the impersonal form (`Видалено нотатку`), and a `:name` is worded around since it cannot be declined. |
| `ro_RO` | `’` | `„…”` | `ș` and `ț` take the comma below (U+0219, U+021B), never the cedilla (U+015F, U+0163). |
| `sq_AL` | `’` (`t’i`, `s’ka`) | `“…”` (CLDR) | Standard Albanian, `ë` and `ç` always written. Polite `ju`; buttons in the second person plural (`Ruani`). |
| `sl_SI` | `’`, rare in Slovenian | `»…«`, pointing inwards | Readers are addressed formally, in lower case (vi). Buttons use the singular imperative (`Shrani`), the usual form in Slovenian software; sentences use the plural (`Izberite`). |
| `et_EE` | `’` | `„…”` | Readers are addressed with `teie`, in lower case. Buttons use the second person singular imperative (`Salvesta`), as Estonian software does, instructions the `teie` imperative (`Valige`). |
| `sk_SK` | `’`, rare in Slovak | `„…“` | Readers are addressed formally, in lower case (vy). Buttons use the infinitive (`Uložiť`), instructions the imperative (`Vyberte`). `ľ`, `ô`, `ä` are Slovak; `ř`, `ě`, `ů` are Czech and appear only where a value quotes Czech. |

## The glossary

A product noun is translated once per language and never differently on another screen (ASD-STE100: one word for one meaning). Add a column for a language, never a row for a word that is not a product noun. A blank cell: the first person translating that language decides.


| English | Strings | ar_SA | fa_IR | ru_RU | ta_IN | bn_BD | si_LK | uz_UZ | hi_IN | ml_IN | fil_PH | ga_IE | vi_VN | th_TH | el_GR | ca_ES | lt_LT | fi_FI | is_IS | hu_HU | nb_NO | da_DK | sv_SE | ko_KR | pl_PL | zh_CN | zh_TW | ja_JP | fr_FR | fr_CA | de_DE | es_ES | es_419 | it_IT | nl_NL | pt_PT | pt_BR | tr_TR | uk_UA | he_IL | en_US | cs_CZ | ms_MY | ro_RO | id_ID | sk_SK | te_IN | hr_HR | et_EE | bg_BG | sl_SI | sq_AL | gu_IN |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| template | 127 | قالب | قالب | шаблон | வார்ப்புரு | টেমপ্লেট | අච්චුව | shablon | टेम्पलेट | ടെംപ്ലേറ്റ് | template | teimpléad | mẫu | เทมเพลต | πρότυπο | plantilla | šablonas | malli | sniðmát | sablon | mal | skabelon | mall | 템플릿 | szablon | 模板 | 範本 | テンプレート | modèle | modèle | Vorlage | plantilla | plantilla | modello | sjabloon | modelo | modelo | şablon | шаблон | תבנית | template | šablona | templat | șablon | templat | šablóna | టెంప్లేట్ | predložak | mall | шаблон | predloga | shabllon | ટેમ્પલેટ |
| account | 119 | حساب | حساب | аккаунт | கணக்கு | অ্যাকাউন্ট | ගිණුම | hisob | खाता | അക്കൗണ്ട് | account | cuntas | tài khoản | บัญชี | λογαριασμός | compte | paskyra | tili | aðgangur | fiók | konto | konto | konto | 계정 | konto | 账户 | 帳戶 | アカウント | compte | compte | Konto | cuenta | cuenta | account | account | conta | conta | hesap | обліковий запис | חשבון | account | účet | akaun | cont | akun | účet | ఖాతా | račun | konto | акаунт | račun | llogari | એકાઉન્ટ |
| section | 107 | قسم | بخش | раздел | பகுதி | বিভাগ | කොටස | boʻlim | अनुभाग | വിഭാഗം | seksyon | rannán | mục | ส่วน | ενότητα | secció | skyrius | osio | hluti | szakasz | seksjon | afsnit | avsnitt | 섹션 | sekcja | 区块 | 區塊 | セクション | section | section | Abschnitt | sección | sección | sezione | sectie | secção | seção | bölüm | розділ | מקטע | section | sekce | bahagian | secțiune | bagian | sekcia | విభాగం | odjeljak | jaotis | раздел | razdelek | seksion | વિભાગ |
| vault | 87 | خزنة | صندوقچه | хранилище | பெட்டகம் | সিন্দুক | සුරක්ෂිතාගාරය | seyf | तिजोरी | നിലവറ | kaban | taisceadán | kho | ห้องนิรภัย | θησαυροφυλάκιο | caixa forta | seifas | holvi | hvelfing | széf | hvelv | boks | valv | 보관함 | sejf | 保险库 | 保險庫 | 保管庫 | coffre | coffre | Tresor | bóveda | bóveda | cassaforte | kluis | cofre | cofre | kasa | сховище | כספת | vault | trezor | bilik kebal | seif | brankas | trezor | ఖజానా | trezor | hoidla | хранилище | trezor | kasafortë | તિજોરી |
| field | 76 | حقل | فیلد | поле | புலம் | ক্ষেত্র | ක්ෂේත්‍රය | maydon | फ़ील्ड | ഫീൽഡ് | field | réimse | trường | ฟิลด์ | πεδίο | camp | laukas | kenttä | reitur | mező | felt | felt | fält | 필드 | pole | 字段 | 欄位 | フィールド | champ | champ | Feld | campo | campo | campo | veld | campo | campo | alan | поле | שדה | field | pole | medan | câmp | kolom | pole | ఫీల్డ్ | polje | väli | поле | polje | fushë | ફીલ્ડ |
| reminder | 76 | تذكير | یادآور | напоминание | நினைவூட்டல் | অনুস্মারক | සිහිකැඳවීම | eslatma | अनुस्मारक | ഓർമ്മപ്പെടുത്തൽ | paalala | meabhrúchán | lời nhắc | การเตือน | υπενθύμιση | recordatori | priminimas | muistutus | áminning | emlékeztető | påminnelse | påmindelse | påminnelse | 리마인더 | przypomnienie | 提醒 | 提醒 | リマインダー | rappel | rappel | Erinnerung | recordatorio | recordatorio | promemoria | herinnering | lembrete | lembrete | hatırlatıcı | нагадування | תזכורת | reminder | připomínka | peringatan | memento | pengingat | pripomienka | రిమైండర్ | podsjetnik | meeldetuletus | напомняне | opomnik | kujtesë | રિમાઇન્ડર |
| contact | 59 | جهة اتصال | مخاطب | контакт | தொடர்பு | পরিচিতি | සම්බන්ධතාව | kontakt | संपर्क | കോൺടാക്റ്റ് | contact | teagmhálaí | liên hệ | ผู้ติดต่อ | επαφή | contacte | kontaktas | yhteystieto | tengiliður | névjegy | kontakt | kontakt | kontakt | 연락처 | kontakt | 联系人 | 聯絡人 | 連絡先 | contact | contact | Kontakt | contacto | contacto | contatto | contact | contacto | contato | kişi | контакт | איש קשר | contact | kontakt | kenalan | contact | kontak | kontakt | పరిచయం | kontakt | kontakt | контакт | stik | kontakt | સંપર્ક |
| passkey | 49 | مفتاح مرور | کلید عبور | ключ доступа | கடவுச்சாவி | পাসকি | මුරයතුර | kirish kaliti | पासकी | പാസ്‌കീ | passkey | paseochair | khóa truy cập | พาสคีย์ | κλειδί πρόσβασης | clau d’accés | prieigos raktas | avainkoodi | aðgangslykill | azonosítókulcs | passnøkkel | adgangsnøgle | passnyckel | 패스키 | klucz dostępu | 通行密钥 | 通行密鑰 | パスキー | clé d’accès | clé d’accès | Passkey | clave de acceso | clave de acceso | passkey | passkey | chave de acesso | chave de acesso | geçiş anahtarı | ключ доступу | מפתח גישה | passkey | přístupový klíč | kunci laluan | cheie de acces | kunci sandi | prístupový kľúč | పాస్‌కీ | pristupni ključ | pääsuvõti | ключ за достъп | ključ za dostop | çelës kalimi | પાસકી |
| group | 47 | مجموعة | گروه | группа | குழு | গোষ্ঠী | කණ්ඩායම | guruh | समूह | ഗ്രൂപ്പ് | grupo | grúpa | nhóm | กลุ่ม | ομάδα | grup | grupė | ryhmä | hópur | csoport | gruppe | gruppe | grupp | 그룹 | grupa | 群组 | 群組 | グループ | groupe | groupe | Gruppe | grupo | grupo | gruppo | groep | grupo | grupo | grup | група | קבוצה | group | skupina | kumpulan | grup | grup | skupina | సమూహం | grupa | rühm | група | skupina | grup | જૂથ |
| relationship | 35 | علاقة | رابطه | связь | உறவு | সম্পর্ক | බැඳීම | munosabat | संबंध | ബന്ധം | relasyon | gaol | quan hệ | ความสัมพันธ์ | σχέση | relació | ryšys | suhde | tengsl | kapcsolat | relasjon | relation | relation | 관계 | relacja | 关系 | 關係 | 関係 | relation | relation | Beziehung | relación | relación | relazione | relatie | relação | relação | ilişki | зв’язок | קשר | relationship | vztah | hubungan | relație | hubungan | vzťah | సంబంధం | odnos | suhe | връзка | odnos | marrëdhënie | સંબંધ |
| security key | 32 | مفتاح أمان | کلید امنیتی | ключ безопасности | பாதுகாப்புச் சாவி | নিরাপত্তা কী | ආරක්ෂක යතුර | xavfsizlik kaliti | सुरक्षा कुंजी | സെക്യൂരിറ്റി കീ | security key | eochair slándála | khóa bảo mật | คีย์ความปลอดภัย | κλειδί ασφαλείας | clau de seguretat | saugos raktas | suojausavain | öryggislykill | biztonsági kulcs | sikkerhetsnøkkel | sikkerhedsnøgle | säkerhetsnyckel | 보안 키 | klucz bezpieczeństwa | 安全密钥 | 安全金鑰 | セキュリティキー | clé de sécurité | clé de sécurité | Sicherheitsschlüssel | llave de seguridad | llave de seguridad | chiave di sicurezza | beveiligingssleutel | chave de segurança | chave de segurança | güvenlik anahtarı | ключ безпеки | מפתח אבטחה | security key | bezpečnostní klíč | kunci keselamatan | cheie de securitate | kunci keamanan | bezpečnostný kľúč | భద్రతా కీ | sigurnosni ključ | turvavõti | ключ за сигурност | varnostni ključ | çelës sigurie | સુરક્ષા કી |
| plan | 27 | خطة | طرح | тариф | திட்டம் | প্ল্যান | සැලැස්ම | tarif | प्लान | പ്ലാൻ | plano | plean | gói | แพ็กเกจ | πρόγραμμα | pla | planas | paketti | leið | csomag | plan | plan | plan | 요금제 | plan | 方案 | 方案 | プラン | formule | forfait | Tarif | plan | plan | piano | pakket | plano | plano | plan | тариф | מסלול | plan | tarif | pelan | plan | paket | plán | ప్లాన్ | plan | pakett | план | paket | plan | પ્લાન |
| value list | 26 | قائمة قيم | فهرست مقادیر | список значений | மதிப்புப் பட்டியல் | মানের তালিকা | අගය ලැයිස්තුව | qiymatlar roʻyxati | मान सूची | ഓപ്ഷൻ ലിസ്റ്റ് | listahan ng halaga | liosta luachanna | danh sách giá trị | รายการค่า | λίστα τιμών | llista de valors | verčių sąrašas | arvolista | gildalisti | értéklista | verdiliste | værdiliste | värdelista | 값 목록 | lista wartości | 选项列表 | 選項清單 | 選択リスト | liste de valeurs | liste de valeurs | Werteliste | lista de valores | lista de valores | elenco di valori | waardelijst | lista de valores | lista de valores | değer listesi | список значень | רשימת ערכים | value list | seznam hodnot | senarai nilai | listă de valori | daftar nilai | zoznam hodnôt | విలువల జాబితా | popis vrijednosti | väärtuste loend | списък със стойности | seznam vrednosti | listë vlerash | મૂલ્ય યાદી |
| block | 19 | كتلة | بلوک | блок | தொகுதி | ব্লক | කණ්ඩය | blok | ब्लॉक | ബ്ലോക്ക് | block | bloc | khối | บล็อก | μπλοκ | bloc | blokas | lohko | blokk | blokk | blokk | blok | block | 블록 | blok | 字段块 | 欄位區塊 | ブロック | bloc | bloc | Block | bloque | bloque | blocco | blok | bloco | bloco | blok | блок | בלוק | block | blok | blok | bloc | blok | blok | బ్లాక్ | blok | plokk | блок | blok | bllok | બ્લૉક |
| marketplace | 17 | السوق | بازارچه | маркетплейс | சந்தை | মার্কেটপ্লেস | වෙළඳපොළ | bozor | मार्केटप्लेस | മാർക്കറ്റ്‌പ്ലേസ് | marketplace | margadh | chợ | มาร์เก็ตเพลส | αγορά | mercat | prekyvietė | markkinapaikka | markaðstorg | piactér | markedsplass | markedsplads | marknadsplats | 마켓플레이스 | rynek | 市场 | 市集 | マーケットプレイス | place de marché | place de marché | Marktplatz | mercado | mercado | mercato | marktplaats | mercado | mercado | pazar | маркетплейс | שוק | marketplace | tržiště | pasaran | piață | marketplace | trhovisko | మార్కెట్‌ప్లేస్ | tržnica | turuplats | пазар | tržnica | treg | માર્કેટપ્લેસ |
| note | 14 | ملاحظة | یادداشت | заметка | குறிப்பு | নোট | සටහන | qayd | नोट | കുറിപ്പ് | tala | nóta | ghi chú | บันทึก | σημείωση | nota | pastaba | muistiinpano | minnispunktur | jegyzet | notat | note | anteckning | 메모 | notatka | 备注 | 備註 | メモ | note | note | Notiz | nota | nota | nota | notitie | nota | nota | not | нотатка | הערה | note | poznámka | nota | notă | catatan | poznámka | గమనిక | bilješka | märge | бележка | zapisek | shënim | નોંધ |
| share | 10 | مشاركة | اشتراک‌گذاری | общий доступ | பங்கிடல் | ভাগ করা | බෙදාගැනීම | ulashish | साझाकरण | പങ്കിടൽ | pagbabahagi | comhroinnt | chia sẻ | การแบ่งปัน | κοινοποίηση | compartició | bendrinimas | jakaminen | deiling | megosztás | deling | deling | delning | 공유 | udostępnianie | 分享 | 分享 | 共有 | partager | partager | teilen | compartir | compartir | condividere | delen | partilhar | compartilhar | paylaşmak | спільний доступ | שיתוף | share | sdílení | kongsi | partajare | berbagi | zdieľanie | భాగస్వామ్యం | dijeljenje | jagamine | споделяне | deljenje | ndaj | શેર |
| API key | 10 | مفتاح API | کلید API | API-ключ | API சாவி | API কী | API යතුර | API kaliti | API कुंजी | API കീ | API key | eochair API | khóa API | คีย์ API | κλειδί API | clau API | API raktas | API-avain | API-lykill | API-kulcs | API-nøkkel | API-nøgle | API-nyckel | API 키 | klucz API | API 密钥 | API 金鑰 | APIキー | clé API | clé API | API-Schlüssel | clave de API | clave de API | chiave API | API-sleutel | chave API | chave de API | API anahtarı | ключ API | מפתח API | API key | klíč API | kunci API | cheie API | kunci API | kľúč API | API కీ | API ključ | API-võti | API ключ | ključ API | çelës API | API કી |
| life event | 2 | حدث حياتي | رویداد زندگی | событие | செயல்பாடு | কার্যকলাপ | ක්‍රියාකාරකම | faoliyat | गतिविधि | ജീവിതസംഭവം | aktibidad | gníomhaíocht | hoạt động | กิจกรรม | δραστηριότητα | activitat | veikla | aktiviteetti | athöfn | tevékenység | aktivitet | aktivitet | aktivitet | 활동 | aktywność | 活动 | 活動 | アクティビティ | événement de vie | événement de vie | Aktivität | actividad | actividad | attività | activiteit | atividade | atividade | etkinlik | подія життя | אירוע חיים | life event | životní událost | peristiwa hidup | eveniment de viață | peristiwa hidup | životná udalosť | జీవిత సంఘటన | životni događaj | elusündmus | житейско събитие | življenjski dogodek | ngjarje jetësore | જીવન પ્રસંગ |
| location | 19 | موقع | مکان | местоположение | இடம் | অবস্থান | ස්ථානය | joy | स्थान | ലൊക്കേഷൻ | lokasyon | suíomh | vị trí | สถานที่ | τοποθεσία | ubicació | vieta | sijainti | staðsetning | helyszín | plassering | placering | plats | 위치 | lokalizacja | 位置 | 位置 | 場所 | emplacement | emplacement | Standort | ubicación | ubicación | luogo | locatie | local | local | konum | місце | מיקום | location | umístění | lokasi | locație | lokasi | umiestnenie | స్థానం | lokacija | asukoht | местоположение | lokacija | vendndodhje | સ્થાન |
| possession type | 19 | نوع الممتلكات | نوع دارایی | тип имущества | உடைமை வகை | সম্পত্তির ধরন | සන්තක වර්ගය | mulk turi | संपत्ति प्रकार | വസ്തുവിന്റെ തരം | uri ng ari-arian | cineál sealúchais | loại tài sản | ประเภททรัพย์สิน | τύπος αποκτήματος | tipus de bé | turto tipas | omaisuustyyppi | eignategund | javaktípus | eiendelstype | ejendelstype | ägodelstyp | 소유물 유형 | typ mienia | 物品类型 | 物品類型 | 所有物の種類 | type de bien | type de bien | Besitztyp | tipo de pertenencia | tipo de pertenencia | tipo di bene | bezittingstype | tipo de bem | tipo de bem | eşya türü | тип речей | סוג חפץ | possession type | typ věci | jenis barang milik | tip de bun | jenis barang | typ veci | వస్తువు రకం | vrsta predmeta | eseme liik | вид вещ | vrsta predmeta | lloj sendi | સંપત્તિ પ્રકાર |
| tag | 23 | وسم | برچسب | тег | குறிச்சொல் | ট্যাগ | ටැගය | teg | टैग | ടാഗ് | tag | clib | từ khóa | แท็ก | λέξη-κλειδί | paraula clau | raktažodis | avainsana | efnisorð | kulcsszó | stikkord | nøgleord | tagg | 태그 | tag | 关键词 | 標籤 | タグ | mot-clé | mot-clé | Schlagwort | palabra clave | palabra clave | parola chiave | tag | palavra-chave | palavra-chave | anahtar kelime | тег | תגית | tag | štítek | teg | cuvânt-cheie | tag | štítok | ట్యాగ్ | oznaka | silt | етикет | oznaka | etiketë | ટૅગ |
| condition | 24 | الحالة | وضعیت ظاهری | состояние | நிலை | অবস্থা | තත්ත්වය | holat | स्थिति | അവസ്ഥ | kondisyon | riocht | tình trạng | สภาพ | κατάσταση | estat | būklė | kunto | ástand | állapot | tilstand | stand | skick | 상태 | stan | 品相 | 品相 | 状態 | état | état | Zustand | estado | estado | condizione | staat | estado | estado | durum | стан | מצב | condition | stav | keadaan | stare | kondisi | stav | స్థితి | stanje | seisukord | състояние | stanje | gjendje | સ્થિતિ, શરત (a rule) |
| knowledge | 11 | المعرفة | دانسته‌ها | знания | அறிவு | জ্ঞান | දැනුම | Bilim | ज्ञान | അറിവ് | Kaalaman | Eolas | Kiến thức | คลังความรู้ | Γνώσεις | Coneixement | Žinios | Tietopankki | Þekking | Tudástár | Kunnskap | Viden | Kunskap | 지식 | Wiedza | 知识库 | 知識庫 | ナレッジ | Connaissances | Connaissances | Wissen | Conocimiento | Conocimiento | Conoscenze | Kennis | Conhecimento | Conhecimento | Bilgi | знання | ידע | knowledge | Znalosti | pengetahuan | Cunoștințe | Pengetahuan | Znalosti | పరిజ్ఞానం | znanje | Teadmised | Знания | Znanje | Njohuritë | જ્ઞાન |
| folder | 27 | مجلد | پوشه | папка | கோப்புறை | ফোল্ডার | ෆෝල්ඩරය | jild | फ़ोल्डर | ഫോൾഡർ | folder | fillteán | thư mục | โฟลเดอร์ | φάκελος | carpeta | aplankas | kansio | mappa | mappa | mappe | mappe | mapp | 폴더 | folder | 文件夹 | 資料夾 | フォルダ | dossier | dossier | Ordner | carpeta | carpeta | cartella | map | pasta | pasta | klasör | папка | תיקייה | folder | složka | folder | dosar | folder | priečinok | ఫోల్డర్ | mapa | kaust | папка | mapa | dosje | ફોલ્ડર |
| list | 109 | قائمة | فهرست | список | பட்டியல் | তালিকা | ලැයිස්තුව | roʻyxat | सूची | ലിസ്റ്റ് | listahan | liosta | danh sách | ลิสต์ | λίστα | llista | sąrašas | lista | listi | lista | liste | liste | lista | 리스트 | lista | 列表 | 清單 | リスト | liste | liste | Liste | lista | lista | lista | lijst | lista | lista | liste | список | רשימה | list | seznam | senarai | listă | daftar | zoznam | జాబితా | popis | loend | списък | seznam | listë | યાદી |
| valuation | 28 | تقييم | ارزش‌گذاری | оценка стоимости | மதிப்பீடு | মূল্যায়ন | තක්සේරුව | baholash | मूल्यांकन | മൂല്യനിർണ്ണയം | pagtatasa | luacháil | định giá | การประเมินมูลค่า | εκτίμηση | valoració | vertinimas | arviointi | verðmat | értékbecslés | verdivurdering | vurdering | värdering | 평가 | wycena | 估值 | 估值 | 評価額 | estimation | estimation | Bewertung | valoración | valoración | valutazione | waardering | avaliação | avaliação | değerleme | оцінка вартості | הערכת שווי | valuation | ocenění | penilaian | evaluare | taksiran | ocenenie | విలువ అంచనా | procjena | hindamine | оценка | cenitev | vlerësim | મૂલ્યાંકન |
| connection | 16 | اتصال | اتصال | подключение | இணைப்பு | সংযোগ | සම්බන්ධ කිරීම | ulanish | कनेक्शन | കണക്ഷൻ | koneksyon | nasc | kết nối | การเชื่อมต่อ | σύνδεση | connexió | jungtis | yhteys | tenging | kapcsolat | tilkobling | forbindelse | anslutning | 연결 | połączenie | 连接 | 連線 | 接続 | connexion | connexion | Verbindung | conexión | conexión | collegamento | verbinding | ligação | conexão | bağlantı | підключення | חיבור | connection | připojení | sambungan | conexiune | koneksi | pripojenie | కనెక్షన్ | veza | ühendus | свързване | povezava | lidhje | જોડાણ |

## Which languages a native speaker has read

A locale ships before a native speaker reads it; this table, and only this table, records which have been read.


| Locale | Read by a native speaker | Notes |
| --- | --- | --- |
| en | Source language | The strings are the keys, written in the code |
| ta_IN | No | Two wordings for every number, grouped as English does. Declares no typography |
| te_IN | No | Two wordings for every number, grouped as English does; people are counted with మంది. Buttons use the polite imperative (`సేవ్ చేయండి`), logs the honorific past (`ఖాతాను సృష్టించారు`), which carries no gender. Case endings are not attached to `:name`. Declares no typography |
| bn_BD | No | Two wordings for every number, grouped as English does. Declares no typography |
| si_LK | No | One wording for every number. Declares no typography |
| uz_UZ | No | One wording for every number. Declares no typography |
| hi_IN | No | Two wordings for every number, and zero groups with the singular, so the singular wording is what a Hindi reader sees at none. Declares no typography |
| ml_IN | Yes | The text of the 26 main screens was read by a native speaker on 2027-01-01, who also settled the glossary; the rest was not. Two wordings for every number, grouped as English does. Product words follow Android’s own Malayalam where it has them. Declares no typography |
| fil_PH | No | Two wordings for every number, though Filipino nouns do not inflect for number, so both wordings usually read the same. Declares no typography |
| ga_IE | No | Three wordings for every number: singular, a dual for exactly two, and a plural. Irish inflects further after 3 to 10 and after 7 to 10, which three wordings cannot reach. Declares no typography |
| vi_VN | No | One wording for every number. Declares no typography |
| id_ID | No | One wording for every number. Declares no typography |
| th_TH | No | One wording for every number. Declares no typography |
| el_GR | No | Two wordings for every number. Declares no typography |
| ca_ES | No | Two wordings for every number. Declares no typography |
| lt_LT | No | Three wordings for every number. Declares no typography |
| fi_FI | No | Two wordings for every number. Declares no typography |
| is_IS | No | Two wordings for every number, so 21 reads as a plural where Icelandic wants the singular. Declares no typography |
| hu_HU | No | Two wordings for every number. Declares no typography |
| nb_NO | No | Two wordings for every number. Declares no typography |
| da_DK | No | Two wordings for every number. Declares no typography |
| sv_SE | No | Two wordings for every number. Declares no typography |
| ko_KR | No | One wording for every number. Declares no typography |
| pl_PL | No | Three wordings for every number. Declares no typography |
| zh_CN | No | One wording for every number. Declares no typography |
| zh_TW | No | One wording for every number. Declares no typography |
| ja_JP | No | One wording for every number. Declares no typography |
| fr_CA | No | Quebec French, adapted from `fr_FR`. Typography declared for the apostrophe, the colon, the guillemets and the address |
| fr_FR | No | Typography declared in full. Read end to end on 2026-09-08 by somebody who does not read it natively: glossary, register, log voice and the framework strings were corrected |
| de_DE | No | Read end to end on 2026-09-08 by somebody who does not read it natively: glossary, register, log voice and the framework strings were corrected |
| es_ES | No | Read end to end on 2026-09-08 by somebody who does not read it natively: glossary, register, log voice and the framework strings were corrected |
| es_419 | No | Adapted string by string from `es_ES`: usted everywhere, logs in the third person preterite, Latin American vocabulary (agregar, computadora, celular, costo, configuración). Two wordings for every number; `RegionalMessageSelector` gives the code the Spanish plural rule, which Laravel does not list for it |
| it_IT | No | |
| nl_NL | No | |
| pt_PT | No | |
| pt_BR | No | |
| tr_TR | No | One wording for every number, which the counted phrases follow |
| ar_SA | No | Six wordings for every number: zero, one, two, three to ten, eleven to ninety-nine, and a hundred or more. One and two are pinned with `{1}` and `{2}`, which Arabic picks for those numbers only, so the singular and the dual read naturally. Logs use the impersonal passive (`أُنشئ القالب`), so no actor’s gender is assumed. Written right to left: the locale declares `direction`, which sets `dir` on every page. Declares no typography |
| fa_IR | No | Two wordings for every number: Laravel gives the first to one only, so zero takes the second. Nouns stay singular after a number, so both wordings often read the same. Formal «شما», buttons as verbal nouns, logs in the passive (`قالب ساخته شد`). Western digits everywhere, and Gregorian dates with Persian month names. Written right to left: the locale declares `direction`, and arrows between two values point left. Declares no typography |
| ru_RU | No | Three wordings for every number, and no wording pinned with `{1}`: Russian picks the singular wording at 21, 31 and 101, so a pinned one would be shown there. Logs use the impersonal passive (`Создан шаблон`), since a past tense verb carries the actor’s gender. Declares no typography |
| uk_UA | No | Three wordings for every number, and no wording pinned with `{1}`, for the same reason as Russian, so a lone item reads with its number and a deletion question does not name the person. The reader is `ви` in lower case, controls take the infinitive, logs the impersonal form (`Створено шаблон`). Declares apostrophe, quotation and the informal pronouns it does not use |
| he_IL | No | Two wordings for every number: one, and everything else, zero included. Buttons use verbal nouns (`שמירה`), sentences use the plural or an impersonal form, and logs use the passive (`נוצר חשבון`), so no reader’s or actor’s gender is assumed. No slash forms and no niqqud. Values open with a Hebrew word where they can, since a paragraph takes its direction from its first letter. Written right to left: the locale declares `direction`. Declares no typography |
| en_US | No | Written from `lang/en.json`: spelling, vocabulary, lists, quotation punctuation and dated or regional examples differ, everything else is the source wording. Two wordings for every number. Declares apostrophe and quotes |
| bg_BG | No | Two wordings for every number: one, then everything else. After a number, a masculine noun that is not a person takes the counting form (`:count контакта`), and people are counted as `души`. Dates spell the month (`5 януари 2027`), because the date inputs read only the four formats of `DateFormatEnum`, not CLDR’s `d.MM.yyyy г.`. Money is quoted in euros |
| cs_CZ | No | Three wordings for every number: one, two to four, and zero or five and more, with the verb agreeing. A phrase pinned with `{1}` needs two further wordings, since Laravel shows the first one when a locale’s wording is missing. Logs use the passive (`Byl vytvořen účet`), so no actor’s gender is assumed; the few sentences that cannot avoid it write `byl(a)`. Names in placeholders are not declined, so the sentence is worded around them |
| hr_HR | No | Three wordings for every number: 1, 21 and 31; 2 to 4 and 22 to 24; then zero, 5 to 20 and the rest. Croatian picks the first wording at 21, so no wording pinned with `{1}` spells the number unless a later condition covers every higher number. Logs use the passive participle (`Izrađen je predložak`), so no actor’s gender is assumed; the few sentences that cannot avoid it write `Bio/la`. Names in placeholders are not declined, so the sentence is worded around them |
| sk_SK | No | Three wordings for every number: one, two to four, and zero or five and more, with the verb agreeing. A phrase pinned with `{1}` needs two further wordings, since Laravel shows the first one when a locale’s wording is missing. Logs use the passive (`Bol vytvorený účet`), so no actor’s gender is assumed; the few sentences that cannot avoid it write `bol(a)`. A person named by a placeholder is introduced as `Osoba :name`, so the verb agrees with `osoba` and the name is not declined. “condition” is `stav` for the state of a possession and `podmienka` for a rule of a smart list |
| ms_MY | No | Malaysian Malay, not Indonesian. One wording for every number, without reduplication after it. Buttons use the bare imperative, logs a `meN-` verb with no subject (`Mencipta akaun`). “condition” is `keadaan` for the state of a possession and `syarat` for a rule of a smart list. Declares no typography |
| ro_RO | No | Three wordings for every number: one, then zero, 2 to 19 and 101 to 119 (`:count contacte`), then 20 and more, which takes `de` (`:count de contacte`). The reader is addressed in the second person plural, mostly without `dumneavoastră`, and buttons are imperative (`Salvați`). Logs use the third person perfect (`A creat șablonul`), which carries no gender. A smart list condition is `condiție`; the glossary's `stare` is the condition of a possession |
| gu_IN | No | Two wordings for every number: one, and everything else, zero included. The reader is `તમે`, controls take the polite imperative (`સાચવો`), and logs the past that agrees with the object (`સંપર્ક બનાવ્યો`), so no actor’s gender is assumed. Western digits. Declares no typography |
| sq_AL | No | Two wordings for every number, the second in the indefinite plural (`:count kontakt` and `:count kontakte`). Buttons use the second person plural (`Ruani`), logs the third person past (`Krijoi llogarinë`), which carries no gender. Field labels and headings take the definite form, a button creating something the indefinite one. `condition` is `gjendje` for the state of a possession and `kusht` for a rule of a smart list. Names in placeholders are not declined, so sentences are worded around them |
| sl_SI | No | Four wordings for every number, taken from the last two digits: 1 (also 101), 2 (the dual), 3 and 4, then everything else, 0 included. Verbs and adjectives agree with each. A phrase pinned with `{1}` still takes four, and the pinned one is also shown at 101, so it keeps `:count` wherever the count can reach 101. Logs use the participle (`Ustvarjen stik`), so no actor’s gender is assumed; the few first person answers write `(a)`. Names in placeholders are not declined, so a noun carries the case |
| et_EE | No | Two wordings for every number: one, then every other number with the noun in the partitive singular (`:count kontakt`, `:count kontakti`). A placeholder never takes a case ending, so phrases are worded around it. Logs use the past tense with no subject (`Lõi konto`). “condition” is `seisukord` for the state of a possession and `tingimus` for a rule of a smart list. Declares the apostrophe and the quotation marks |

Add a row when a locale is registered. Change No to Yes only once somebody who reads the language has read the file, saying in the notes what they covered.

## Adding rules to a language

1. Write its section above, with the rule and why.
2. Declare it under `typography` in its `config/localization.php` entry: `apostrophe`, `quotes`, `space_before`, `forbidden_words`, all optional. Name what the language uses.
3. Fix whatever the check then reports.

The command needs no change: it knows only what a locale declares.
