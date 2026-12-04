<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "drveni-lavirint",
  "version": 2,
  "title": {
    "sr": "Drveni lavirint",
    "en": "The Wooden Maze"
  },
  "story": {
    "sr": "Put se oslobađa kada ploče promene mesta.",
    "en": "The path clears when the panels shift."
  },
  "hint": {
    "sr": "Počni od ploče na levoj strani.",
    "en": "Start with the panel on the left."
  },
  "artifact": {
    "sr": "Drveni pečat",
    "en": "Wooden Seal"
  },
  "difficulty": "medium",
  "material": "wood",
  "parts": [
    {
      "id": "left",
      "type": "slider",
      "label": {
        "sr": "Leva ploča",
        "en": "Left panel"
      },
      "position": [
        -1.52,
        0.1,
        0
      ],
      "size": [
        0.16,
        0.35,
        0.85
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
      "id": "front",
      "type": "slider",
      "label": {
        "sr": "Prednja ploča",
        "en": "Front panel"
      },
      "position": [
        0,
        0.1,
        1.12
      ],
      "size": [
        0.9,
        0.3,
        0.16
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "left": 1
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
      "id": "right",
      "type": "slider",
      "label": {
        "sr": "Desna ploča",
        "en": "Right panel"
      },
      "position": [
        1.52,
        0.1,
        0
      ],
      "size": [
        0.16,
        0.35,
        0.85
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "front": 1,
            "left": 0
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
        "sr": "Klin lavirinta",
        "en": "Maze pin"
      },
      "position": [
        0,
        0.1,
        -1.12
      ],
      "size": [
        0.2,
        0.55,
        0.2
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "right": 1,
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
    },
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
          "requires": {
            "right": 1
          }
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
            "pin": 1,
            "front": 0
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
    "sr": "Leva propušta prednju. Desna čeka da se leva vrati. Poklopac čeka povratak prednje.",
    "en": "The left lets the front pass. The right waits for the left to return. The lid waits for the front to return."
  }
}
PUZZLE_JSON
, true);
