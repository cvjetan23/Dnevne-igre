<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "vezba-tajna-casovnicara",
  "version": 4,
  "title": {
    "sr": "Vežba: čekić",
    "en": "Practice: hammer"
  },
  "story": {
    "sr": "Utisni drveni klin. Njegov kosi kraj potiskuje opružni zasun ispod poklopca.",
    "en": "Drive the wooden pin inward. Its sloping end depresses the spring latch below the lid."
  },
  "hint": {
    "sr": "Zatik je izdignut. Probaj blag udarac.",
    "en": "The peg stands proud. Try a gentle tap."
  },
  "artifact": {
    "sr": "Mesingani amblem",
    "en": "Brass emblem"
  },
  "difficulty": "medium",
  "material": "wood",
  "parts": [
    {
      "id": "peg",
      "type": "button",
      "appearance": "peg",
      "label": {
        "sr": "Drveni zatik",
        "en": "Wooden peg"
      },
      "position": [
        0,
        0.58,
        1.48
      ],
      "size": [
        0.25,
        0.25,
        0.28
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
          "axis": "z",
          "travel": -0.14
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
            "peg": 1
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
            -1.4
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
    "shape": "cylinder",
    "finish": "oak",
    "treasure": "star",
    "marks": [
      "↓"
    ],
    "assembly": "linked-v1"
  }
}
PUZZLE_JSON
,true);
