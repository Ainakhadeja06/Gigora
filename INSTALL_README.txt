GIGORA - GROUP MEMBER INSTALLATION AND SETUP
===========================================
This kit contains a fresh database schema, 14 fictional job listings, and
a safe environment configuration template. It does NOT contain the full
website or the original owner's personal data. Obtain the full gigora
project folder ZIP from your group member as well.

1. INSTALL SOFTWARE
   - XAMPP with PHP 8.3 (same version family as the original development setup)
   - Visual Studio Code
   - Google Chrome
   - No Composer installation needed.

2. EXTRACT SOURCE CODE
   - Extract the provided complete project ZIP into XAMPP's htdocs folder.
   - The final location should be C:\xampp\htdocs\gigora or, if installed
     under xampp_new, C:\xampp_new\htdocs\gigora.
   - The app, public, system, writable folders and spark file must be directly
     inside gigora (not nested inside another gigora folder).
   - Verify app\ThirdParty\dompdf\autoload.inc.php exists.
   - Start Apache and MySQL in the XAMPP Control Panel.

3. IMPORT DATABASE
   - Open http://localhost/phpmyadmin/
   - Create the database gigora if needed.
   - Select gigora, click Import, select gigora.sql from this kit, then Go.
   - This creates users, jobs, applications and payment_details with no data.
   - Do NOT import a database containing private user records, bank details
     or passwords from another group member.

4. CONFIGURE ENVIRONMENT
   - Copy env.example from this kit into the gigora root.
   - Rename that copy to .env in VS Code (enable Windows file extensions if needed).
   - Adjust database username/password/port if your local XAMPP differs.
   - In VS Code terminal, run the appropriate command for your PHP path:
     C:\xampp\php\php.exe -r "echo 'encryption.key = hex2bin:', bin2hex(random_bytes(32)), PHP_EOL;"
     OR for xampp_new:
     C:\xampp_new\php\php.exe -r "echo 'encryption.key = hex2bin:', bin2hex(random_bytes(32)), PHP_EOL;"
   - Copy the printed encryption.key line into .env. Generate it once only.
   - Keep .env private and never share it or commit it to GitHub.

5. OPEN THE WEBSITE
   - Visit http://localhost/gigora/public/
   - If the framework reports the intl extension missing, open Apache Config >
     PHP (php.ini), uncomment extension=intl and restart Apache.
   - Dompdf needs DOM and mbstring. MySQLi and OpenSSL are also required for
     database access and encrypted payment details.

6. CREATE SAMPLE ACCOUNTS AND JOBS
   - Register an employer account (e.g. employer@example.com) and an applicant
     account (e.g. applicant@example.com) using your own local test passwords.
   - After registering an employer, import gigora_sample_jobs.sql into gigora
     via phpMyAdmin.
   - This adds 14 fictional but natural-looking job listings. They are assigned
     to employer@example.com if present, otherwise to the first employer account.
   - Job dates are relative to the date of import. Registration Assistant is
     a same-day job for testing the complete application/payment workflow.
   - If imported again for the same employer, identical sample titles/companies
     are skipped. Do not import the older demo seed as well.

7. TEST
   - Employer: create/edit/delete job, review applications, export PDF.
   - Applicant: browse/search/apply and track application status.
   - Employer: accept an eligible job and confirm completion after work date.
   - Applicant: submit fictional bank details after confirmed completion.
   - Employer: view submitted payment details for their own job.
   - For academic demonstration only; never use actual payment information.

8. SHARING / GITHUB
   The owner should make a copy of the complete source folder before sharing.
   Remove the real .env from the COPY only; use the template in this kit.
   Exclude private files and contents of writable/session (or sessions), writable/logs, writable/cache
   and writable/debugbar where present, preserving the folders and protective .htaccess or
   index files. Use the fresh SQL scripts instead of exporting private data.
   Zip the sanitized source folder (including the CodeIgniter system files and
   packaged Dompdf) and upload it to the group's shared Drive/private GitHub repository.
   A localhost URL is only available on the computer running XAMPP.
