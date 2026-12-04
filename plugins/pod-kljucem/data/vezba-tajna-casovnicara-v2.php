<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "vezba-tajna-casovnicara",
  "version": 2,
  "title": {
    "sr": "Vežba: čekić",
    "en": "Practice: hammer"
  },
  "story": {
    "sr": "Dva prstena otvaraju put do zaboravljenog ključa.",
    "en": "Two rings guard a forgotten key."
  },
  "hint": {
    "sr": "Zatik je izdignut. Probaj blag udarac.",
    "en": "The peg stands proud. Try a gentle tap."
  },
  "artifact": {
    "sr": "Zvezda časovničara",
    "en": "Clockmaker’s Star"
  },
  "difficulty": "medium",
  "material": "brass",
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
        -0.8,
        0.1,
        -1.15
      ],
      "size": [
        0.3,
        0.3,
        0.18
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
            "peg": 1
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
    "sr": "Zatik mora da legne u svoje ležište.",
    "en": "The peg must settle into its socket."
  }
}
PUZZLE_JSON
, true);
