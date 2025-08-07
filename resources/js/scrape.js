import puppeteer from 'puppeteer';

const scrape = async () => {
  const browser = await puppeteer.launch({ headless: true });
  const page = await browser.newPage();

  await page.goto('https://www.freejobalert.com/latest-notifications/', { waitUntil: 'domcontentloaded' });

  const data = await page.$$eval('table.lattbl tbody tr.lattrbord', rows => {
    return rows.map(row => {
      const cells = row.querySelectorAll('td');
      return {
        postDate: cells[0]?.innerText.trim() || '',
        board: cells[1]?.innerText.trim() || '',
        postName: cells[2]?.innerText.trim() || '',
        qualification: cells[3]?.innerText.trim() || '',
        advtNo: cells[4]?.innerText.trim() || '',
        lastDate: cells[5]?.innerText.trim() || '',
        moreInfoLink: cells[6]?.querySelector('a')?.href || ''
      };
    });
  });

  await browser.close();

  // Only this line outputs data to STDOUT
  console.log(JSON.stringify(data));
  console.log('Total posts scraped:', data.length);
};

scrape().catch(err => {
  // Don't output anything to stdout
  console.error('Script Error:', err.message);
  process.exit(1);
});
