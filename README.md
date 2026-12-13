# jsonld-local-business-india

Generates a `LocalBusiness` (or any subtype such as `ProfessionalService`) JSON-LD block for an Indian business from one JSON file. Empty optional fields are dropped, so the output stays valid.

## Usage

Requires PHP 8.0 or newer.

    cp business.example.json business.json
    php generate.php business.json

Paste the printed `<script type="application/ld+json">` block into the `<head>` of your page.

## Fields

| Field | Required | Notes |
| --- | --- | --- |
| name, url, telephone, address | Yes | `address` takes street, city, state and postalCode; the country is always IN |
| type | No | Defaults to LocalBusiness |
| email, priceRange | No | |
| geo | No | latitude and longitude of the real premises |
| googleMapsUrl | No | Your Google Business Profile map link, output as `hasMap` |
| areaServed | No | List of cities or regions |
| hours | No | List of days, opens and closes |
| sameAs | No | Profile URLs you actually own |

Keep the name, address and phone identical to your Google Business Profile, and only describe premises and services that exist. Check the output with Google's Rich Results Test before publishing.

## License

MIT
