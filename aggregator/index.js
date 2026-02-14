import sqlite3 from 'sqlite3';

const args = process.argv.slice(2);
const options = {
  'min_age': 0,
  'description': ''
};

args.forEach(arg => {
  const [key, value] = arg.split("=");
  options[key] = value;
});

const episodes = options.episodes.match(/https:\/\/vidmoly\.to\/embed-[a-zA-Z0-9]+\.html/g);

const db = new sqlite3.Database(options.db, (err) => {
  if (err) {
    console.error('Erreur lors de la connexion :', err.message);
  } else {
    console.log('Connexion à la base SQLite réussie.');

    db.all(`SELECT * FROM series WHERE slug = "${options.slug}"`, [], (err, rows) => {
      if (err) {
        throw err;
      }

      if (rows.length > 0) {
        throw 'Serie déjà présente';
      }

      db.run(`INSERT INTO series (slug, title, description, cover, year, min_age, last_ep) VALUES (?, ?, ?, ?, ?, ?, ?)`, [
        options.slug,
        options.title,
        options.description,
        options.cover,
        options.year,
        options.min_age,
        episodes.length
      ], () => {
        db.all(`SELECT * FROM series WHERE slug = "${options.slug}"`, [], (err, rows) => {
          if (err) {
            throw err;
          }

          let serieId = rows[0].id;

          for (let i = 0; i < episodes.length; i++) {
            db.run(`INSERT INTO episodes (title, position, video_url, serie_id) VALUES (?, ?, ?, ?)`, [
              'Episode ' + (i + 1),
              i,
              episodes[i],
              serieId
            ], () => {
              console.log('Episode ' + (i + 1) + ' Ajouté !');
            });
          }
        });
      });
    });
  }
});