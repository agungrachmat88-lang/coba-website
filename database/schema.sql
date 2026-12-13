CREATE TABLE IF NOT EXISTS admins (
  id BIGSERIAL PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash TEXT NOT NULL,
  created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
  updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS site_content (
  id BIGSERIAL PRIMARY KEY,
  content_key VARCHAR(100) NOT NULL UNIQUE,
  content_value TEXT NOT NULL DEFAULT '',
  updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS contact_messages (
  id BIGSERIAL PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  subject VARCHAR(180) NOT NULL,
  message TEXT NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'new' CHECK (status IN ('new','read','replied','archived')),
  created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_contact_messages_created_at ON contact_messages(created_at DESC);
CREATE INDEX IF NOT EXISTS idx_contact_messages_status ON contact_messages(status);

INSERT INTO site_content (content_key, content_value) VALUES
('hero_title','Membangun masa depan dengan inovasi dan integritas.'),
('hero_description','Kami hadir sebagai mitra bertumbuh yang mengutamakan kualitas, kolaborasi, dan dampak nyata bagi masyarakat.'),
('about_title','Tempat gagasan tumbuh menjadi solusi.'),
('about_description','COBA adalah identitas institusi yang berorientasi pada kemajuan. Dengan semangat profesionalisme dan keterbukaan, kami membangun lingkungan yang mendorong potensi, memperkuat kolaborasi, dan menciptakan nilai berkelanjutan.'),
('contact_email','halo@coba.id')
ON CONFLICT (content_key) DO NOTHING;
