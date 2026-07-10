# blade-app-practice

## 概要
COACHTECH 教材 Tutorial 9-2「Bladeテンプレート ハンズオン演習」で作成した成果物です。  
提供されたbladeファイル（resources/views/products/index.blade.php）からブラウザ上に「商品一覧ページ」を表示させるコントローラーやルーティングの作成を行いました。

## 使用技術
- PHP 8.x
- Laravel 10.x
- Blade テンプレート

## 学んだこと
- Laravelでの条件分岐（@if）と反復（@forelse）でのデータ表示
- @forelseを用いたデータ（変数）が空の場合の処理
- 提供されたBladeから「必要な変数」を読み解き、コントローラーで準備する流れ

## 詰まったところやその解決方法
- view()関数に変数($pageTitle,$products,$lastUpdate)を第2変数として渡す必要がありましたが、  最初はそのままカンマ区切りで3つ渡してしまいエラー表示で悩みました。  
解決策はcompact('pageTitle','product','lastUpdate')を第2変数とすればよく、compact()関数の理解が深まりました。
- $productsをキー：name、category、price、in_stockの連想配列として最初はそのまま変数設定していましたが、  ブラウザ表示の際bladeファイルにcount()が含まれており連想配列に対応していないためにエラー表示が起こりました。  $productsをコレクション型にすることと、配列内の連想配列をそれぞれオブジェクト型(object)にすることで解決しました。

## 動作確認
 http://localhost/products にアクセス

## 画面キャプチャ
<img width="1208" height="1052" alt="Image" src="https://github.com/user-attachments/assets/f7e03522-6fc6-421a-a19a-c4e54c04ae35" />
