<?php
// Bundled JSON stays server-side; direct HTTP requests must not disclose solutions.
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "vezba-skriveni-mehanizam",
  "version": 1,
  "title": {
    "sr": "Vežba: Skriveni mehanizam",
    "en": "Practice: The Hidden Mechanism"
  },
  "story": {
    "sr": "Ispitaj i poleđinu kamene kutije.",
    "en": "Examine the back of the stone box, too."
  },
  "hint": {
    "sr": "Na zadnjoj strani postoji mali kružni detalj.",
    "en": "There is a small round detail on the back."
  },
  "artifact": {
    "sr": "Kameni kompas",
    "en": "Stone Compass"
  },
  "difficulty": "easy",
  "material": "stone",
  "parts": [
    {
      "id": "button",
      "type": "button",
      "label": {
        "sr": "Zadnje dugme",
        "en": "Rear button"
      },
      "position": [
        0,
        0.2,
        -1.12
      ],
      "size": [
        0.35,
        0.35,
        0.2
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {}
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ]
    },
    {
      "id": "slide",
      "type": "slider",
      "label": {
        "sr": "Bočna ploča",
        "en": "Side panel"
      },
      "position": [
        1.52,
        0.1,
        0
      ],
      "size": [
        0.15,
        0.35,
        0.8
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "button": 1
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ]
    },
    {
      "id": "lid",
      "type": "hinge",
      "label": {
        "sr": "Poklopac",
        "en": "Lid"
      },
      "position": [
        0,
        0.9,
        0
      ],
      "size": [
        2.8,
        0.18,
        2.05
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "slide": 1,
            "button": 0
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ]
    }
  ],
  "win": {
    "lid": 1
  },
  "author": "Đorđe Cvjetan",
  "license": "Original procedural content; project license",
  "sources": [],
  "reviewed_on": "2026-12-04",
  "fiction": true,
  "practice": true,
  "inscription": {
    "sr": "Zadnje dugme oslobađa ploču. Poklopac se otvara kada se dugme odmara.",
    "en": "The rear button releases the panel. The lid opens when the button rests."
  }
}
PUZZLE_JSON
, true);
