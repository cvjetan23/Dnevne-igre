<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "vezba-prvi-kljuc",
  "version": 4,
  "title": {
    "sr": "Vežba: ruka",
    "en": "Practice: hand"
  },
  "story": {
    "sr": "Pomeranjem osigurača oslobađaš preklopnu kopču na ivici knjige. Kopča ostaje vezana za povez.",
    "en": "Slide the safety aside to free the clasp at the book’s fore-edge. The clasp stays hinged to the binding."
  },
  "hint": {
    "sr": "Potraži kratak osigurač na prednjoj ivici poveza. On mora potpuno da se skloni sa kopče.",
    "en": "Find the short safety slider at the fore-edge. It must move completely clear of the clasp."
  },
  "artifact": {
    "sr": "Poruka na svitku",
    "en": "A message on a scroll"
  },
  "difficulty": "easy",
  "material": "wood",
  "parts": [
    {
      "id": "slide",
      "type": "slider",
      "label": {
        "sr": "Osigurač kopče",
        "en": "Clasp safety slider"
      },
      "position": [
        1.63,
        0.47,
        0
      ],
      "size": [
        0.4,
        0.24,
        0.12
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
      ],
      "appearance": "panel",
      "visual": {
        "face": "right",
        "motion": {
          "mode": "translate",
          "axis": "z",
          "travel": 0.5
        }
      }
    },
    {
      "id": "pin",
      "type": "removable",
      "label": {
        "sr": "Preklopna kopča",
        "en": "Hinged clasp"
      },
      "position": [
        1.62,
        0.54,
        0
      ],
      "size": [
        0.3,
        0.62,
        0.12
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
          "requires": {
            "slide": 1
          }
        }
      ],
      "appearance": "bolt",
      "visual": {
        "face": "right",
        "motion": {
          "mode": "rotate",
          "axis": "z",
          "travel": -1.4,
          "pivot": [
            0,
            -0.31,
            0
          ]
        }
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
        0.84,
        0
      ],
      "size": [
        3.15,
        0.14,
        2.35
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
            -1.48,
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
    "sr": "Prati vođice, oslonce i mesta na kojima se delovi dodiruju.",
    "en": "Follow the guides, supports and points where the parts meet."
  },
  "construction": {
    "shape": "book",
    "finish": "walnut",
    "treasure": "scroll",
    "marks": [
      "Ⅰ → Ⅱ"
    ],
    "assembly": "linked-v1"
  }
}
PUZZLE_JSON
,true);
