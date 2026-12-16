# Tips

Tips is a compact WordPress theme for short answers and code snippets. It puts search up front and gives each article a narrow column for its title and date.

![Tips with a centered teal masthead, search, and two short CSS articles](docs/home.png)

[Mobile home page](docs/mobile.png) · [Mobile article and comments](docs/post-mobile.png)

## Setup

Download the repository ZIP. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**, then activate **Tips**. The theme was tested with WordPress 7.2 and PHP 8.5 and requires PHP 8.2 or later.

If you are replacing an older installation, back up the site and keep the existing theme folder name. WordPress uses it to associate saved theme settings and menu assignments with the theme.

Set the site name, tagline, logo, and site icon in WordPress. Use the **Code** block for snippets. The **Footer** widget area can hold links or an opt-in form from a newsletter plugin.

Posts support categories, tags, featured images, and threaded comments. Use the block editor or the classic editor. If another plugin handles descriptions, you can disable the theme’s meta description with the `tips_meta_description` filter.

## Demo

Import [`demo/content.xml`](demo/content.xml) on a test site with **Tools → Import → WordPress**. Set the home page to **Your latest posts** and assign the sample pages to your primary menu.

## Languages

Choose **English (United States)** or **فارسی** under **Settings → General → Site Language**. The theme follows the site’s reading direction and translates interface labels. To add a language, start with [`languages/tips.pot`](languages/tips.pot). Translate your menu labels and content in WordPress.

## About this theme

This theme previously appeared as **CSSTips v1.0**. The display name is now **Tips**; posts, tags, and the existing `footer` widget area remain.

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [GNU General Public License v2 or later](LICENSE)

## More themes by Araz Gray

[Rebellion](https://github.com/arazgray/rebellion) · [Nihil](https://github.com/arazgray/nihil) · [Grayboy](https://github.com/arazgray/grayboy) · [Lightboard](https://github.com/arazgray/lightboard) · [DoNext](https://github.com/arazgray/donext) · [Notepad](https://github.com/arazgray/notepad) · [ClassicWeb](https://github.com/arazgray/classicweb)
