UPDATE products
SET image_path = 'assets/images/joia-07-aliancas.jpg'
WHERE slug IN ('alianca-essencia', 'alianca-horizonte')
  AND image_path = 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=900&q=85';

UPDATE products
SET image_path = 'assets/images/joia-03-anel-esmeralda-formatura.jpg'
WHERE slug = 'anel-aurora'
  AND image_path = 'https://images.unsplash.com/photo-1603561596112-db6f1c6a9c2c?auto=format&fit=crop&w=900&q=85';

UPDATE products
SET image_path = 'assets/images/joia-07-aliancas.jpg'
WHERE slug = 'alianca-raizes'
  AND image_path = 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=900&q=85';
