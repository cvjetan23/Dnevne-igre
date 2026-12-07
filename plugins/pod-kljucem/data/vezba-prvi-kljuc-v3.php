<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "vezba-prvi-kljuc",
  "version": 3,
  "title": {
    "sr": "Vežba: ruka",
    "en": "Practice: hand"
  },
  "story": {
    "sr": "Prorez u drvetu krije prvi trag.",
    "en": "A groove in the wood holds the first clue."
  },
  "hint": {
    "sr": "Potraži mesingani klizač na prednjoj strani.",
    "en": "Look for the brass slider on the front."
  },
  "artifact": {
    "sr": "Mesingano pero",
    "en": "Brass Feather"
  },
  "difficulty": "easy",
  "material": "wood",
  "parts": [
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
      ],
      "visual": {
        "face": "front",
        "motion": {
          "mode": "rotate",
          "axis": "z",
          "travel": 1.5,
          "pivot": [
            -1.4,
            0,
            0
          ]
        }
      }
    }
  ],
  "win": {
    "lid": 1
  },
  "author": "Đorđe Cvjetan",
  "license": "Original procedural content; project license",
  "sources": [],
  "reviewed_on": "2026-12-07",
  "fiction": true,
  "practice": true,
  "inscription": {
    "sr": "Klizač skriva klin. Klin čuva poklopac.",
    "en": "The slider conceals a pin. The pin guards the lid."
  },
  "construction": {
    "shape": "book",
    "finish": "walnut",
    "treasure": "scroll",
    "marks": [
      "Ⅰ → Ⅱ"
    ]
  }
}
PUZZLE_JSON
,true);
