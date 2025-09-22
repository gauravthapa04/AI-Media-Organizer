# AI Media Organizer

Automatically tag and organize your WordPress Media Library using AI image recognition APIs. Enhance your workflow with smart tags, smart folders, and natural language search—all seamlessly integrated into the WordPress admin.

---

## Features

- **AI-Powered Tagging:** Automatically detect objects, people, places, colors, and more using OpenAI, Google Vision, or AWS Rekognition (pluggable).
- **Smart Tags:** Tags are stored as attachment meta and editable in the Media Library.
- **Smart Folders:** Instantly group images by detected tags for easy browsing.
- **Natural Language Search:** Find images with queries like "blue sofa" or "mountain landscape".
- **Bulk Scan:** Tag existing images with a single action.
- **Settings Page:** Choose API provider, enter API key, manage tag vocabulary, and enable/disable auto-tagging.
- **Secure & Lightweight:** Only scans new uploads unless bulk action is used. Follows WordPress coding standards.

---

## Installation

1. Download or clone this repository into your `wp-content/plugins/` directory:
   ```sh
   git clone https://github.com/yourusername/ai-media-organizer.git
   ```
2. Activate the plugin from the WordPress admin Plugins page.

---

## Usage

- **Upload Images:** New uploads are auto-tagged using your selected AI provider.
- **Edit Tags:** Edit or remove tags in the Media Library (list, grid, or modal view).
- **Smart Folders:** Browse images grouped by tag under Media > Smart Folders.
- **Search:** Use the search bar in Smart Folders for instant, tag-based results.
- **Bulk Scan:** Use the bulk action in the Media Library to tag existing images.

---

## Settings

Go to **Media > AI Media Organizer** to configure:
- **API Provider:** Choose OpenAI, Google Vision, or AWS Rekognition.
- **API Key:** Enter your API key (see below).
- **Auto-Tagging:** Enable or disable automatic tagging on upload.
- **Tag Vocabulary:** Optionally restrict tags to a custom vocabulary.

---

## API Setup

You must obtain your own API key from your chosen provider:

- **OpenAI Vision:** [Get API Key](https://platform.openai.com/signup)
- **Google Vision:** [Get API Key](https://console.cloud.google.com/)
- **AWS Rekognition:** [Get API Key](https://console.aws.amazon.com/)

Enter your API key in the plugin settings page.

---

## Contributing

Pull requests are welcome! For major changes, please open an issue first to discuss what you would like to change.

1. Fork the repo
2. Create your feature branch (`git checkout -b feature/YourFeature`)
3. Commit your changes (`git commit -am 'Add new feature'`)
4. Push to the branch (`git push origin feature/YourFeature`)
5. Open a pull request

---

## License

This project is licensed under the MIT License. See [LICENSE](LICENSE) for details.

---

## Credits

- Built with ❤️ for the WordPress community.
- Uses the OpenAI, Google Vision, and AWS Rekognition APIs.
