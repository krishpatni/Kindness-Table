# Contributing to The Kindness Table

Thank you for your interest in contributing to **The Kindness Table**! Contributions that improve food rescue logistics, accessibility, security, or developer experience are always welcome.

## How to Contribute

1. **Fork the repository** on GitHub (`krishpatni/Kindness-Table`).
2. **Clone your fork** into your local XAMPP `htdocs` folder:
   ```bash
   git clone https://github.com/YOUR-USERNAME/Kindness-Table.git kindness-table
   cd kindness-table
   ```
3. **Set up locally**:
   - Start **Apache** and **MySQL** in XAMPP.
   - Import `database/kindness_table_v2.sql` in phpMyAdmin.
   - Copy `php/config.example.php` to `php/config.php` and configure your local settings.
4. **Create a feature branch**:
   ```bash
   git checkout -b feature/your-feature-name
   ```
5. **Test your changes** across the Donor, NGO, Delivery, and Admin portals.
6. **Commit & Push**:
   ```bash
   git commit -m "Add: short description of your change"
   git push origin feature/your-feature-name
   ```
7. **Open a Pull Request** describing what you changed and why.

## Ideas for First Contributions

- Email / SMS / WhatsApp notifications for new surplus donations
- Expiry countdown warning alerts for donors and NGOs
- Multi-language UI localization
- Automated PHPUnit / API integration tests
- Accessibility & mobile responsiveness enhancements
