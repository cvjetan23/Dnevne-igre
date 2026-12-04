<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "prvi-kljuc",
  "version": 2,
  "title": {
    "sr": "Prvi ključ",
    "en": "The First Key"
  },
  "story": {
    "sr": "Prorez u drvetu krije prvi trag.",
    "en": "A groove in the wood holds the first clue."
  },
  "hint": {
    "sr": "Pregledaj poleđinu. Mali prorez nije ukras.",
    "en": "Inspect the back. The small slot is not decoration."
  },
  "artifact": {
    "sr": "Mesingano pero",
    "en": "Brass Feather"
  },
  "difficulty": "easy",
  "material": "wood",
  "parts": [
    {
      "id": "screw",
      "type": "rotator",
      "appearance": "screw",
      "label": {
        "sr": "Mesingani šraf",
        "en": "Brass screw"
      },
      "position": [
        0,
        0.1,
        -1.13
      ],
      "size": [
        0.4,
        0.4,
        0.15
      ],
      "max": 2,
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
        },
        {
          "id": "to-2-from-1",
          "from": 1,
          "to": 2,
          "requires": {}
        },
        {
          "id": "to-1-from-2",
          "from": 2,
          "to": 1,
          "requires": {}
        }
      ]
    },
    {
      "id": "slide",
      "type": "slider",
      "label": {
        "sr": "Prednji klizač",
        "en": "Front slider"
      },
      "position": [
        0,
        0.1,
        1.12
      ],
      "size": [
        1.1,
        0.22,
        0.15
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "screw": 2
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
      "id": "pin",
      "type": "removable",
      "label": {
        "sr": "Skriveni klin",
        "en": "Hidden pin"
      },
      "position": [
        0.8,
        0.3,
        1.12
      ],
      "size": [
        0.18,
        0.45,
        0.18
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "slide": 1
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ],
      "reveal": {
        "slide": 1
      }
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
            "pin": 1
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
  "practice": false,
  "inscription": {
    "sr": "Šraf oslobađa klizač. Klizač skriva klin.",
    "en": "The screw frees the slider. The slider conceals the pin."
  }
}
PUZZLE_JSON
, true);
