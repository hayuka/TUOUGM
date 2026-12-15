# PRESS記事 固定ページ登録資料

広報承認済み原稿をローカルWordPressから書き出した、日英8固定ページの本番手動登録資料です。HTML本文ファイルはローカルに登録済みの本文をそのまま保存しており、文章の編集や画像の追加はしていません。

## 登録情報

| 言語 | ローカルID | ページタイトル | スラッグ | 親ページ | 公開予定URL | Bogo翻訳ページ |
|---|---:|---|---|---|---|---|
| JA | 970 | 横須賀ハードコアからガンプラ・パンクへ | `yokosuka-hardcore` | `/press/` | https://tuougm.zakubaka.com/press/yokosuka-hardcore/ | EN 971 |
| EN | 971 | From Yokosuka Hardcore to Gunpla Punk | `yokosuka-hardcore` | `/en/press/` | https://tuougm.zakubaka.com/en/press/yokosuka-hardcore/ | JA 970 |
| JA | 972 | 道具は変わっても、DIY精神は変わらない | `different-tools-same-diy-spirit` | `/press/` | https://tuougm.zakubaka.com/press/different-tools-same-diy-spirit/ | EN 973 |
| EN | 973 | Different Tools. Same DIY Spirit. | `different-tools-same-diy-spirit` | `/en/press/` | https://tuougm.zakubaka.com/en/press/different-tools-same-diy-spirit/ | JA 972 |
| JA | 974 | 日本からフランスへ、そして再び | `japan-france` | `/press/` | https://tuougm.zakubaka.com/press/japan-france/ | EN 975 |
| EN | 975 | Du Japon à la France, et retour | `japan-france` | `/en/press/` | https://tuougm.zakubaka.com/en/press/japan-france/ | JA 974 |
| JA | 976 | GUNPLA IS NOT DEAD. | `gunpla-is-not-dead` | `/press/` | https://tuougm.zakubaka.com/press/gunpla-is-not-dead/ | EN 977 |
| EN | 977 | GUNPLA IS NOT DEAD. | `gunpla-is-not-dead` | `/en/press/` | https://tuougm.zakubaka.com/en/press/gunpla-is-not-dead/ | JA 976 |

ローカル投稿IDは登録時の参照用です。本番ではIDが異なるため、本番管理画面でページと翻訳ペアを選択してください。親ページは日本語 `/press/`、英語 `/en/press/` です。

## 抜粋・SEO title

以下の承認済み値を各ページの抜粋と標準カスタムフィールド `tuougm_seo_title` に登録してください。

| ローカルID | 抜粋（meta description） | `tuougm_seo_title` |
|---:|---|---|
| 970 | 1980年代の横須賀でLOST FIGHTSを結成し、1989年にフランスのコンピレーションに参加。音楽、映像、ウェブ開発を経てTUOUGMが誕生するまでの軌跡を紹介する公式プレス記事。 | 横須賀ハードコアからガンプラ・パンクへ｜TUOUGM |
| 971 | From LOST FIGHTS in 1980s Yokosuka and a 1989 French compilation to TUOUGM: the creator’s journey through hardcore, video, web development and Gunpla punk. | From Yokosuka Hardcore to Gunpla Punk \| TUOUGM |
| 972 | 横須賀のハードコア、映像制作、ウェブ開発、生成AIによる音楽制作。TUOUGMの創設者Taku hayukaが歩んだ技術の変遷と、変わらないDIY精神を紹介する。 | 道具は変わっても、DIY精神は変わらない｜TUOUGM |
| 973 | From 1980s Japanese hardcore to AI-assisted Gunpla punk, discover how Taku hayuka’s creative tools have changed while TUOUGM’s DIY spirit endures. | Different Tools. Same DIY Spirit. \| TUOUGM |
| 974 | 1989年、横須賀のLOST FIGHTSがフランスのPanx Vinyl Zine 03に参加。実現しなかったツアーから37年、TUOUGMとしてフランスの音楽シーンとのつながりを再び求める。 | 日本からフランスへ、そして再び｜TUOUGM |
| 975 | In 1989, Yokosuka’s LOST FIGHTS appeared on France’s Panx Vinyl Zine 03. In 2026, TUOUGM seeks to reconnect with that underground music scene. | From Japan to France and Back \| TUOUGM |
| 976 | ガンプラ愛好家の日常をパンクに変えるTUOUGM。公開済みの6曲入りEP「STACKISM」、架空のバンド、独自の世界観、生成AIとDIY精神を紹介する公式プレス記事。 | GUNPLA IS NOT DEAD. プラモデルとパンク｜TUOUGM |
| 977 | TUOUGM turns Gunpla fandom into punk music. Explore the released six-track EP STACKISM, a fictional band, an original universe and its independent creative approach. | GUNPLA IS NOT DEAD. \| Gunpla Punk Music \| TUOUGM |

## 本文HTML

各ファイルの本文を固定ページ本文へ貼り付けてください。

| ローカルID | 言語 | HTMLファイル |
|---:|---|---|
| 970 | JA | [ja-yokosuka-hardcore.html](ja-yokosuka-hardcore.html) |
| 971 | EN | [en-yokosuka-hardcore.html](en-yokosuka-hardcore.html) |
| 972 | JA | [ja-different-tools-same-diy-spirit.html](ja-different-tools-same-diy-spirit.html) |
| 973 | EN | [en-different-tools-same-diy-spirit.html](en-different-tools-same-diy-spirit.html) |
| 974 | JA | [ja-japan-france.html](ja-japan-france.html) |
| 975 | EN | [en-japan-france.html](en-japan-france.html) |
| 976 | JA | [ja-gunpla-is-not-dead.html](ja-gunpla-is-not-dead.html) |
| 977 | EN | [en-gunpla-is-not-dead.html](en-gunpla-is-not-dead.html) |

現在の8本文HTMLには画像 `img` 要素はありません。記事データ上の画像素材は公開許可待ちのため登録していません。画像を追加する場合は、許可・配置先・alt・キャプションを別途確定してください。

## 本番登録手順

1. 本番の既存PRESS固定ページを親として確認する。日本語は `/press/`、英語は `/en/press/`。
2. 各言語の子固定ページを下書きで作成し、上表のタイトル・スラッグ・親ページを設定する。ローカルIDは本番で使わない。
3. 対応するHTMLファイルの本文をWordPress固定ページ本文へ貼り付ける。
4. 抜粋欄へ上表の抜粋を登録する。テーマがタグを除去してmeta descriptionへ出力する。
5. 標準カスタムフィールド `tuougm_seo_title` へSEO titleを記載どおり登録する。
6. Bogoで日英の翻訳ペアを相互に関連付ける。ローカルIDではなくタイトル・スラッグを照合し、本番のページを選択する。
7. 下書きで本文・リンク・抜粋・SEO titleをレビューし、承認後に公開する。

## 公開後の確認

- 8つの公開予定URLがHTTP 200で正しい言語の本文を返す。
- canonicalが各ページ自身を指し、hreflangが日英の翻訳ペアを相互参照する。
- `<title>`、`og:title`、`twitter:title`がSEO titleと一致し、各タグが重複しない。
- meta descriptionが抜粋に一致し、1件のみ出力される。
- ページタイトルのH1が1件で、本文のH2/H3構造が維持される。
- PRESS一覧のREAD ARTICLEが対応する公開済み記事へ遷移する。
- 未承認画像が本文・メディアに含まれていない。
- 日英切り替え、Swup遷移、PDFリンク、固定プレイヤーを確認する。
