<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "vezba-skriveni-mehanizam",
  "version": 3,
  "title": {
    "sr": "Vežba: šrafciger i makaze",
    "en": "Practice: screwdriver and scissors"
  },
  "story": {
    "sr": "Ispitaj i poleđinu kamene kutije.",
    "en": "Examine the back of the stone box, too."
  },
  "hint": {
    "sr": "Šraf se okreće, vezica se seče.",
    "en": "Turn the screw, cut the binding."
  },
  "artifact": {
    "sr": "Kameni kompas",
    "en": "Stone Compass"
  },
  "difficulty": "easy",
  "material": "stone",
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
      "id": "cord",
      "type": "removable",
      "appearance": "cord",
      "label": {
        "sr": "Vezica",
        "en": "Binding cord"
      },
      "position": [
        0,
        -0.48,
        1.2
      ],
      "size": [
        2.55,
        0.1,
        0.1
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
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
            "screw": 2,
            "cord": 1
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
          "axis": "x",
          "travel": -1.5,
          "pivot": [
            0,
            0,
            -1.02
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
    "sr": "Dva okreta oslobađaju šraf.",
    "en": "Two turns release the screw."
  },
  "construction": {
    "shape": "toolchest",
    "finish": "oak",
    "treasure": "key",
    "marks": [
      "⌁"
    ]
  }
}
PUZZLE_JSON
,true);
