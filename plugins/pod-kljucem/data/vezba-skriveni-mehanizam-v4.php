<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "vezba-skriveni-mehanizam",
  "version": 4,
  "title": {
    "sr": "Vežba: šrafciger i makaze",
    "en": "Practice: screwdriver and scissors"
  },
  "story": {
    "sr": "Vezica kroz ušicu poklopca i zarobljeni šraf na poleđini drže kovčežić zatvorenim. Oslobodi oba oslonca.",
    "en": "A cord through the lid eye and a captive rear screw retain the chest. Release both restraints."
  },
  "hint": {
    "sr": "Šraf se okreće, vezica se seče.",
    "en": "Turn the screw, cut the binding."
  },
  "artifact": {
    "sr": "Mesingani ključ",
    "en": "Brass key"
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
        0.7,
        -1.18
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
      ],
      "visual": {
        "face": "back",
        "motion": {
          "mode": "rotate",
          "axis": "z",
          "travel": -6.28
        }
      }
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
        0.9,
        1.2
      ],
      "size": [
        1.6,
        0.09,
        0.09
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
      ],
      "visual": {
        "face": "front",
        "motion": {
          "mode": "translate",
          "axis": "y",
          "travel": 0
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
    "sr": "Prati vođice, oslonce i mesta na kojima se delovi dodiruju.",
    "en": "Follow the guides, supports and points where the parts meet."
  },
  "construction": {
    "shape": "toolchest",
    "finish": "oak",
    "treasure": "key",
    "marks": [
      "⌁"
    ],
    "assembly": "linked-v1"
  }
}
PUZZLE_JSON
,true);
